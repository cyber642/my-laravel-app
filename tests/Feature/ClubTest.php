<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Place;
use App\Models\Tariff;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Livewire\Livewire;
use Tests\TestCase;
use App\Models\Wallet;
use Illuminate\Support\Lottery;

class ClubTest extends TestCase
{
    // Кошелёк сохраняет баланс при завершении транзакции.
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        $this->artisan('migrate');
    }

    public function test_registration_gives_only_client_and_one_empty_wallet(): void
    {
        $this->post('/register', [
            'name' => 'Иван', 'email' => 'test@example.org', 'role' => 'admin',
            'password' => 'password', 'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();

        $user = auth()->user();
        $this->assertSame(['client'], $user->getRoleNames()->all());
        $this->assertSame(1, $user->wallet()->count());
        $this->assertEquals(0, $user->wallet->balanceFloat);
        $this->get('/wallets')->assertForbidden();
    }

    public function test_seeded_client_balance(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->assertDatabaseHas('wallets', ['holder_id' => User::role('client')->firstOrFail()->id, 'balance' => 100000]);
    }

    public function test_manager_and_admin_access_and_balance_adjustments(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $manager = User::factory()->create();
        $this->actingAs(User::role('admin')->firstOrFail());
        Livewire::test('pages::user.show', ['user' => $manager])->call('changeRole', 'manager')->assertSee('manager');
        $manager->refresh();
        $this->actingAs($manager)->get('/')->assertOk()->assertSee('Панель менеджера');
        $this->get('/wallets')->assertForbidden();
        $this->get('/placeBlocks/create')->assertForbidden();
        $this->get('/games/create')->assertOk();
        Livewire::test('pages::user.show', ['user' => $manager])->call('changeRole', 'client')->assertForbidden();

        $admin = User::role('admin')->firstOrFail();
        $this->assertFalse($admin->hasRole('client'));
        $this->actingAs($admin)->get('/wallets')->assertOk();
        $form = Livewire::test('pages::user.wallet')->set('form.userId', $manager->id);
        $form->set('form.amount', '-1')->call('save')->assertHasErrors('form.amount');
        $form->set('form.amount', '100.50')->call('save')->assertHasNoErrors()
            ->assertSet('form.amount', null)->assertSee('Баланс · 100,50 ₽');
        $form->set('form.operation', 'withdraw')->set('form.amount', '101')->call('save')
            ->assertHasErrors('form.amount')->assertSee('В кошельке недостаточно средств.')
            ->assertDontSee('Операция выполнена.');
        $form->set('form.amount', '40')->call('save')->assertHasNoErrors()->assertSee('Баланс · 60,50 ₽');
        $form->set('form.amount', '25')->set('form.userId', $admin->id)
            ->assertSet('form.amount', null)->assertSet('form.operation', 'deposit');
        $form->set('form.userId', '')->assertSet('account', null)->assertDontSee('Последние операции');
        $this->assertEquals(60.50, $manager->fresh()->wallet->balanceFloat);
        $this->assertDatabaseHas('wallets', ['holder_id' => $manager->id, 'balance' => 6050]);
    }

    public function test_tariffs_follow_the_selected_place(): void
    {
        Place::create(['number' => 1, 'zone' => 'main']);
        $vip = Place::create(['number' => 2, 'zone' => 'vip']);
        $main = Tariff::create(['name' => 'Main only', 'zone' => 'main', 'price' => 100]);
        Tariff::create(['name' => 'VIP only', 'zone' => 'vip', 'price' => 200]);

        Livewire::test('pages::booking.map')
            ->assertSee('Main only')->assertDontSee('VIP only')
            ->set('form.tariff_id', $main->id)->assertSet('price', 100)
            ->set('form.place_id', $vip->id)->assertSet('price', null)->assertSet('form.tariff_id', null)
            ->assertSee('VIP only')->assertDontSee('Main only')
            ->set('form.place_id', '')->assertSet('place', null);
    }

    public function test_payment_failure_success_conflict_and_single_refund(): void
    {
        $user = User::factory()->create();
        $place = Place::create(['number' => 1]);
        $tariff = Tariff::create(['name' => 'Основной', 'price' => 150]);
        $this->actingAs($user);
        $form = fn () => Livewire::test('pages::booking.map')
            ->set('form.place_id', $place->id)
            ->set('form.tariff_id', $tariff->id)
            ->set('form.starts_at', today()->addDay()->format('Y-m-d').'T17:00')
            ->set('form.ends_at', today()->addDay()->format('Y-m-d').'T18:00');

        $form()->set('form.ends_at', today()->addDays(2)->format('Y-m-d').'T02:00')->call('book')->assertHasErrors('form.ends_at');
        $form()->call('book')->assertHasErrors('payment');
        $this->assertDatabaseCount('bookings', 0);
        \DB::transaction(fn () => $user->fresh()->depositFloat(200));
        $this->assertDatabaseHas('wallets', ['holder_id' => $user->id, 'balance' => 20000]);
        $form()->call('book')->assertHasNoErrors()->assertRedirect(route('userProfile'));
        $booking = Booking::sole();
        $this->assertEquals(150, $booking->paid_amount);
        $form()->assertSee('18:10')->call('book')->assertHasErrors('form.place_id');
        $this->assertEquals(50, $user->fresh()->wallet->balanceFloat);
        $this->assertDatabaseHas('wallets', ['holder_id' => $user->id, 'balance' => 5000]);

        $this->seed(RolePermissionSeeder::class);
        $this->actingAs(User::role('admin')->firstOrFail());
        $edit = fn () => Livewire::test('pages::booking.edit', ['booking' => $booking->fresh()])
            ->set('form.status', 'cancelled')->call('update');
        $edit()->assertHasNoErrors();
        $edit()->assertHasErrors('form.status');
        $this->assertEquals(200, $user->fresh()->wallet->balanceFloat);
        $this->assertSame(3, $user->transactions()->count());
    }

    public function test_profile_top_up_credits_only_once(): void
    {
        $this->get('/userProfile')->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->actingAs($user);
        $page = Livewire::test('pages::user.profile')->assertSee('Пополнить')
            ->call('toggleTopUp');
        $key = $page->get('form.paymentKey');
        $page->set('form.amount', 0)->call('topUp')->assertHasErrors('form.amount')
            ->assertSet('form.paymentKey', $key)->set('form.amount', '150.25');

        Lottery::alwaysWin(fn () => $page->call('topUp')->assertHasNoErrors()
            ->assertSee('Кошелёк пополнен')->assertSee('150,25')->assertSee('Пополнение кошелька №'));
        $form = $page->instance()->form;
        $form->amount = '150.25';
        $form->paymentKey = $key;
        Lottery::alwaysLose(fn () => $form->store());
        $this->assertDatabaseCount('transactions', 1);
        $this->assertDatabaseHas('wallets', ['holder_id' => $user->id, 'balance' => 15025]);
    }

    public function test_declined_top_up_allows_a_new_attempt(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $page = Livewire::test('pages::user.profile')->call('toggleTopUp')->set('form.amount', '200');
        try {
            Lottery::fix([false, true, false, false, true]);
            $key = $page->get('form.paymentKey');
            $page->call('topUp')->assertSee('недостаточно средств');
            $this->assertNotSame($key, $page->get('form.paymentKey'));
            $page->call('topUp')->assertSee('Ошибка перевода');
            $this->assertDatabaseCount('transactions', 0);
            $page->call('topUp')->assertSee('Кошелёк пополнен');
            $this->assertDatabaseCount('transactions', 1);
            $this->assertDatabaseHas('wallets', ['holder_id' => $user->id, 'balance' => 20000]);
        } finally {
            Lottery::determineResultNormally();
        }
    }

    public function test_interrupted_credit_rolls_back_and_can_be_retried(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $page = Livewire::test('pages::user.profile')->call('toggleTopUp')->set('form.amount', '50');
        $key = $page->get('form.paymentKey');
        $fail = true;
        Wallet::updating(function () use (&$fail) {
            if ($fail) {
                throw new \RuntimeException('Test payment interruption');
            }
        });

        $this->assertThrows(
            fn () => Lottery::alwaysWin(fn () => $page->call('topUp')),
            \RuntimeException::class,
            'Test payment interruption'
        );
        $page->assertSet('form.paymentKey', $key);
        $this->assertDatabaseCount('wallet_top_ups', 0);
        $this->assertDatabaseCount('transactions', 0);
        $this->assertDatabaseHas('wallets', ['holder_id' => $user->id, 'balance' => 0]);

        $fail = false;
        Lottery::alwaysWin(fn () => $page->call('topUp')->assertHasNoErrors());
        $this->assertDatabaseCount('transactions', 1);
        $this->assertDatabaseHas('wallets', ['holder_id' => $user->id, 'balance' => 5000]);
    }

    public function test_pagination_keeps_lists_separate_and_resets_on_selection(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::role('admin')->firstOrFail();
        $client = User::role('client')->firstOrFail();
        $place = Place::create(['number' => 1]);
        $tariff = Tariff::create(['name' => 'Main', 'price' => 100]);
        $this->travelTo(today()->setTime(8, 0));

        for ($i = 1; $i <= 11; $i++) {
            Place::create(['number' => $i + 1]);
            Tariff::create(['name' => 'Тариф '.$i, 'price' => 100 + $i]);
            \App\Models\Game::create(['name' => 'Игра '.$i, 'genre' => 'Стратегия']);
            User::factory()->create();
            $client->depositFloat(10);
            Booking::create([
                'user_id' => $client->id, 'place_id' => $place->id, 'tariff_id' => $tariff->id,
                'starts_at' => now()->addHours($i), 'ends_at' => now()->addHours($i)->addMinutes(30),
                'status' => 'confirmed',
            ]);
            $place->blocks()->create([
                'start_at' => now()->addHours($i)->addMinutes(45),
                'end_at' => now()->addHours($i)->addMinutes(55), 'reason' => 'Проверка '.$i,
            ]);
        }

        $this->actingAs($admin);
        foreach (['place', 'game', 'user', 'booking', 'place-block', 'tariff'] as $name) {
            Livewire::test('pages::'.$name.'.index')->assertSee('Далее')
                ->call('nextPage')->assertSet('paginators.page', 2)->assertSee('Назад');
        }

        Livewire::test('pages::user.wallet')->set('form.userId', $client->id)
            ->call('nextPage', 'operations')->assertSet('paginators.operations', 2)
            ->set('form.userId', $admin->id)->assertSet('paginators.operations', 1)
            ->assertSee('Операций пока нет');

        $this->actingAs($client);
        Livewire::test('pages::user.profile')->call('nextPage', 'bookings')
            ->assertSet('paginators.bookings', 2)->assertSet('paginators.operations', 1)
            ->call('nextPage', 'operations')->assertSet('paginators.operations', 2)
            ->assertSet('paginators.bookings', 2);
        Livewire::test('pages::main')->call('nextPage', 'tariffs')
            ->assertSee('Тариф 11')->assertDontSee('Тариф 2');
        Livewire::test('pages::booking.map')->assertSee('09:45')->assertDontSee('13:45')
            ->call('nextPage', 'schedule')->assertSee('13:45')->assertDontSee('09:45')
            ->set('form.place_id', Place::where('number', 2)->value('id'))
            ->assertSet('paginators.schedule', 1)->assertSee('Предстоящих броней и блокировок нет');

        $client->syncRoles(['manager']);
        Livewire::test('pages::booking.index')->assertSee('Далее')
            ->call('nextPage')->assertSee('09:00')->assertDontSee('19:00');
    }

    public function test_night_hours_duration_and_payment(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $client = User::role('client')->firstOrFail();
        $this->actingAs($client);
        Place::create(['number' => 1]);
        $night = Tariff::create(['name' => 'Луна', 'price' => 150, 'is_night' => true]);
        $day = today()->addDay()->format('Y-m-d');
        $next = today()->addDays(2)->format('Y-m-d');

        Livewire::test('pages::booking.map')
            ->assertSeeHtml('wire:model.live="form.starts_at"')
            ->set('form.starts_at', $day.'T20:59')->set('form.ends_at', $day.'T22:00')
            ->assertDontSee('Луна')
            ->set('form.starts_at', $day.'T22:00')->set('form.ends_at', $next.'T06:00')
            ->assertSee('Луна')->set('form.tariff_id', $night->id)->assertSee('Итого · 1200 ₽')
            ->set('form.ends_at', $next.'T06:01')->assertDontSee('Луна')->assertSet('form.tariff_id', null)
            ->set('form.starts_at', $day.'T21:00')->set('form.ends_at', $day.'T21:59')
            ->set('form.tariff_id', $night->id)->call('book')->assertHasErrors('form.ends_at')
            ->set('form.ends_at', $day.'T23:30')->assertSee('Итого · 375 ₽')->call('book')->assertHasNoErrors();

        $this->assertEquals(375, Booking::sole()->paid_amount);
        $this->assertEquals(625, $client->fresh()->wallet->balanceFloat);
    }

    public function test_manager_and_tariff_archive(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $manager = User::where('email', 'manager@example.ru')->firstOrFail();
        $tariff = Tariff::create(['name' => 'Основной', 'price' => 200]);
        $night = Tariff::create(['name' => 'Луна', 'price' => 100, 'is_night' => true]);
        $place = Place::create(['number' => 1]);
        $this->actingAs($manager)->get('/')->assertSee('Панель менеджера');
        $this->get(route('user.edit', $manager))->assertForbidden();
        $this->get(route('tariff.edit', $tariff))->assertForbidden();
        Livewire::test('pages::user.edit', ['user' => $manager])->call('update')->assertForbidden();
        Livewire::test('pages::tariff.edit', ['tariff' => $tariff])->call('update')->assertForbidden();
        Livewire::test('pages::tariff.index')->call('delete', $tariff->id)->assertForbidden();
        Livewire::test('pages::tariff.index')->call('toggleDeleted')->assertForbidden();

        $day = today()->addDay()->format('Y-m-d');
        Livewire::test('pages::booking.create')
            ->set('form.user_id', $manager->id)->set('form.place_id', $place->id)
            ->set('form.starts_at', $day.'T10:00')->set('form.ends_at', $day.'T12:00')
            ->set('form.tariff_id', $night->id)->call('save')->assertHasErrors('form.tariff_id')
            ->set('form.tariff_id', $tariff->id)->assertSee('Итого · 400 ₽')->call('save')->assertHasNoErrors();

        $this->actingAs(User::role('admin')->firstOrFail());
        $list = Livewire::test('pages::tariff.index');
        $this->assertSame([$night->id, $tariff->id], $list->instance()->tariffs->pluck('id')->all());
        $list->call('toggleSort');
        $this->assertSame([$tariff->id, $night->id], $list->instance()->tariffs->pluck('id')->all());
        $list->call('delete', $tariff->id)->assertDontSee('Основной')
            ->call('toggleDeleted')->assertSee('Восстановить');
        $this->assertSoftDeleted($tariff);
        $this->assertDatabaseCount('bookings', 1);
        $list->call('restore', $tariff->id)->call('toggleDeleted')->assertSee('Основной');
    }

    public function test_manager_deletes_games_and_unpaid_bookings_only(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $client = User::role('client')->firstOrFail();
        $place = Place::create(['number' => 1]);
        $game = \App\Models\Game::create(['name' => 'Race', 'genre' => 'Sport']);
        $game->places()->attach($place);
        $booking = Booking::create([
            'user_id' => $client->id, 'place_id' => $place->id,
            'tariff_id' => Tariff::create(['name' => 'Main', 'price' => 150])->id,
            'starts_at' => today()->addDay(), 'ends_at' => today()->addDay()->addHour(), 'status' => 'confirmed',
        ]);

        $this->actingAs($client);
        Livewire::test('pages::game.index')->assertDontSee('Удалить')->call('delete', $game->id)->assertForbidden();
        Livewire::test('pages::booking.index')->call('delete', $booking->id)->assertForbidden();

        $this->actingAs(User::role('manager')->firstOrFail());
        Livewire::test('pages::game.show', ['game' => $game])->assertSee('Удалить');
        Livewire::test('pages::game.index')->assertSee('Удалить')->call('delete', $game->id)->assertOk();
        $this->assertModelMissing($game);
        $this->assertDatabaseCount('game_places', 0);
        $this->assertModelExists($place);

        $booking->paid_amount = 150;
        $booking->save();
        Livewire::test('pages::booking.index')->assertDontSee('Удалить')->call('delete', $booking->id)->assertForbidden();
        $this->assertModelExists($booking);
        $booking->paid_amount = null;
        $booking->save();
        Livewire::test('pages::booking.index')->assertSee('Удалить')->call('delete', $booking->id)->assertOk();
        $this->assertModelMissing($booking);
    }

    public function test_admin_delete_buttons_and_manager_restrictions(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::role('admin')->firstOrFail();
        $client = User::role('client')->firstOrFail();
        $user = User::factory()->create();
        $place = Place::create(['number' => 42]);
        $block = $place->blocks()->create([
            'start_at' => now(), 'end_at' => now()->addHour(), 'reason' => 'Ремонт',
        ]);

        $this->actingAs(User::role('manager')->firstOrFail());
        foreach (['user' => $user, 'place' => $place, 'place-block' => $block] as $page => $item) {
            Livewire::test('pages::'.$page.'.index')->assertDontSee('Удалить')
                ->call('delete', $item->id)->assertForbidden();
        }

        $this->actingAs($admin);
        Livewire::test('pages::place.index')->assertSee('Удалить')
            ->call('delete', $place->id)->assertHasErrors('delete');
        Livewire::test('pages::place-block.index')->assertSee('Удалить')
            ->call('delete', $block->id)->assertHasNoErrors();
        $this->assertModelMissing($block);
        Livewire::test('pages::place.index')->call('delete', $place->id)->assertHasNoErrors();
        $this->assertModelMissing($place);
        Livewire::test('pages::user.index')->assertSee('Удалить')
            ->call('delete', $admin->id)->assertHasErrors('delete')
            ->call('delete', $client->id)->assertHasErrors('delete')
            ->call('delete', $user->id)->assertHasNoErrors();
        $this->assertModelMissing($user);
        $this->assertModelExists($admin);
        $this->assertModelExists($client);
    }

    public function test_client_header_links_to_read_only_games_and_tariffs(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->actingAs(User::role('client')->firstOrFail());
        $home = $this->get('/')->assertOk();
        $game = \App\Models\Game::create(['name' => 'Race', 'genre' => 'Sport']);
        $tariff = Tariff::create(['name' => 'Standard', 'price' => 150]);

        foreach (['game' => $game, 'tariff' => $tariff] as $section => $item) {
            $home->assertSee('href="'.route($section.'.index').'"', false);
            $this->get(route($section.'.index'))->assertOk()->assertDontSee('Создать')->assertDontSee('Удалить');
            $this->get(route($section.'.show', $item))->assertOk()->assertDontSee('Изменить')->assertDontSee('Удалить');
            $this->get(route($section.'.create'))->assertForbidden();
            $this->get(route($section.'.edit', $item))->assertForbidden();
        }
    }

    public function test_admin_wallet_retries_do_not_repeat_deposits_or_withdrawals(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $this->actingAs(User::role('admin')->firstOrFail());
        $page = Livewire::test('pages::user.wallet')->set('form.userId', $user->id);

        foreach (['deposit' => '150.50', 'withdraw' => '40.25'] as $operation => $amount) {
            $key = $page->get('form.operationKey');
            $page->set('form.operation', $operation)->set('form.amount', $amount)
                ->call('save')->assertHasNoErrors();
            $this->assertNotSame($key, $page->get('form.operationKey'));

            $retry = clone $page->instance()->form;
            $retry->operationKey = $key;
            $retry->amount = $amount;
            $retry->store();
        }

        $this->assertEquals(110.25, $user->fresh()->wallet->balanceFloat);
        $this->assertSame(2, $user->transactions()->count());
    }

    public function test_admin_booking_paths_and_completion_after_tariff_archiving(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::role('admin')->firstOrFail();
        $this->actingAs($admin);
        $admin->depositFloat(500);
        $place = Place::create(['number' => 1]);
        $tariff = Tariff::create(['name' => 'Main', 'price' => 150]);
        $day = today()->addDay()->format('Y-m-d');

        $create = Livewire::test('pages::booking.create')
            ->set('form.user_id', $admin->id)->set('form.place_id', $place->id)
            ->set('form.starts_at', $day.'T10:00')->set('form.ends_at', $day.'T11:00')
            ->set('form.tariff_id', $tariff->id);
        $create->set('form.status', 'completed')->call('save')->assertHasErrors('form.status');
        $create->set('form.status', 'confirmed')->call('save')->assertHasNoErrors();
        $manual = Booking::sole();
        $this->assertNull($manual->paid_amount);
        $this->assertEquals(500, $admin->fresh()->wallet->balanceFloat);

        Livewire::test('pages::booking.map')->set('form.place_id', $place->id)
            ->set('form.starts_at', $day.'T12:00')->set('form.ends_at', $day.'T13:00')
            ->set('form.tariff_id', $tariff->id)->call('book')->assertHasNoErrors();
        $paid = Booking::whereNotNull('paid_amount')->sole();
        $this->assertEquals(350, $admin->fresh()->wallet->balanceFloat);

        $this->travelTo(today()->addDay()->setTime(10, 30));
        foreach ([$manual, $paid] as $booking) {
            Livewire::test('pages::booking.edit', ['booking' => $booking])
                ->set('form.status', 'completed')->call('update')->assertHasErrors('form.status');
            $this->assertSame('confirmed', $booking->fresh()->status);
        }

        $tariff->delete();
        $this->travelTo(today()->setTime(11, 0));
        Livewire::test('pages::booking.edit', ['booking' => $manual])
            ->assertSee('архив')->set('form.status', 'completed')->call('update')->assertHasNoErrors();
        $this->assertSame('completed', $manual->fresh()->status);
        Livewire::test('pages::booking.edit', ['booking' => $manual->fresh()])
            ->set('form.ends_at', $day.'T11:10')->set('form.tariff_id', $tariff->id)
            ->set('form.status', 'confirmed')->call('update')->assertHasErrors('form.tariff_id');
    }
}

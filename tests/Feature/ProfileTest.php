<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_must_sign_in_to_see_their_account(): void
    {
        $this->get(route('userProfile'))->assertRedirect(route('login'));
    }

    public function test_account_shows_the_signed_in_users_balance(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('userProfile'))
            ->assertOk()->assertSeeText($user->name)->assertSee('Мои брони')->assertSee('Баланс');
    }
}

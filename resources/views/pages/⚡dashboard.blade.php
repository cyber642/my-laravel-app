<?php

use App\Models\Booking;
use App\Models\Game;
use App\Models\Place;
use App\Models\PlaceBlock;
use App\Models\Tariff;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $sections = [];

    public function mount()
    {
        $this->sections = [
            ['place.index', 'Места', Place::count()],
            ['placeBlock.index', 'Блокировки', PlaceBlock::count()],
            ['game.index', 'Игры', Game::count()],
            ['tariff.index', 'Тарифы', Tariff::count()],
            ['booking.index', 'Бронирования', Booking::count()],
            ['user.index', 'Пользователи', User::count()],
        ];
    }

    #[Computed]
    public function shift()
    {
        return Booking::with(['place', 'user'])->where('status', 'confirmed')
            ->where('starts_at', '<', today()->addDay())
            ->where('ends_at', '>', now())
            ->orderBy('starts_at')->orderBy('id')->paginate(8);
    }
};
?>

<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <h1 class="mb-6 text-3xl font-semibold tracking-tight">{{ auth()->user()->hasRole('admin') ? 'Админ-панель' : 'Панель менеджера' }}</h1>
    @if(auth()->user()->hasRole('admin'))
        <a href="{{ route('wallet.index') }}" class="mb-6 inline-block rounded-lg bg-[#313545] px-5 py-3 text-sm font-medium text-white">Управление кошельками →</a>
    @else
        <section class="mb-6 rounded-2xl bg-[#313545] p-6 text-white">
            <h2 class="text-xl font-semibold">Рабочая смена · {{ now()->format('d.m.Y') }}</h2>
            <div class="mt-4 flex flex-wrap gap-3 text-sm font-medium">
                <a class="rounded-lg bg-teal-300 px-4 py-3 text-slate-900" href="{{ route('booking.create') }}">Создать бронь</a>
                <a class="rounded-lg border border-white/40 px-4 py-3" href="{{ route('game.create') }}">Добавить игру</a>
            </div>
        </section>
        <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="mb-3 text-xl font-semibold">Ближайшие брони на сегодня</h2>
            <div class="divide-y divide-slate-100">
                @forelse($this->shift as $booking)
                    <a class="flex flex-wrap justify-between gap-3 py-3 text-sm hover:text-teal-700" href="{{ route('booking.show', $booking) }}">
                        <strong>ПК №{{ $booking->place->number }} · {{ $booking->user->name }}</strong>
                        <span>{{ $booking->starts_at->format('d.m H:i') }} — {{ $booking->ends_at->format('d.m H:i') }}</span>
                        <span>{{ $booking->paid_amount !== null ? 'Оплачено' : 'Без оплаты через кошелёк' }}</span>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">На сегодня активных броней нет.</p>
                @endforelse
            </div>
            {{ $this->shift->links('components.pagination') }}
        </section>
    @endif
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($sections as [$route, $label, $count])
            <a href="{{ route($route) }}" class="rounded-2xl border border-slate-200 bg-white p-6 hover:border-teal-600">
                <h2 class="flex justify-between font-medium text-slate-600">{{ $label }} <span class="text-xl text-teal-700">→</span></h2>
                <p class="mt-4 text-3xl font-semibold">{{ $count }}</p>
            </a>
        @endforeach
    </div>
</main>

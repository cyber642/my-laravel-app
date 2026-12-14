<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.main')] class extends Component {
    public function with()
    {
        return ['sections' => [
            ['place.index', 'Места', \App\Models\Place::count()],
            ['placeBlock.index', 'Блокировки', \App\Models\PlaceBlock::count()],
            ['game.index', 'Игры', \App\Models\Game::count()],
            ['tariff.index', 'Тарифы', \App\Models\Tariff::count()],
            ['booking.index', 'Бронирования', \App\Models\Booking::count()],
            ['user.index', 'Пользователи', \App\Models\User::count()],
        ]];
    }
};
?>

<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <h1 class="mb-6 text-3xl font-semibold tracking-tight">{{ auth()->user()->hasRole('admin') ? 'Админ-панель' : 'Управление клубом' }}</h1>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($sections as [$route, $label, $count])
            <a href="{{ route($route) }}" class="rounded-2xl border border-slate-200 bg-white p-6 hover:border-teal-600">
                <h2 class="flex justify-between font-medium text-slate-600">{{ $label }} <span class="text-xl text-teal-700">→</span></h2>
                <p class="mt-4 text-3xl font-semibold">{{ $count }}</p>
            </a>
        @endforeach
    </div>
</main>

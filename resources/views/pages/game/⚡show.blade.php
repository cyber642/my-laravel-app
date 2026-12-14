<?php

use App\Models\Game;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public Game $game;

    public function delete()
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        $this->game->delete();
        return redirect()->route('game.index');
    }
};
?>

<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
    <a href="{{ route('game.index') }}" class="text-sm font-medium text-teal-700 hover:underline">← Игры</a>
    <h1 class="mb-6 mt-3 break-words text-2xl font-semibold tracking-tight sm:text-3xl">{{ $game->name }}</h1>
    <section class="rounded-2xl border border-slate-200 bg-white px-5 py-3 sm:px-8">
        <dl class="divide-y divide-slate-100">
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Жанр</dt>
                <dd class="min-w-0 break-words font-medium">{{ $game->genre }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Описание</dt>
                <dd class="min-w-0 break-words font-medium">{{ $game->description }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Компьютеры</dt>
                <dd class="min-w-0 break-words font-medium">{{ $game->places->map(fn ($pc) => '№'.$pc->number.' ('.$pc->zone.')')->join(', ') ?: 'Нет мест' }}</dd>
            </div>
        </dl>
        @if(auth()->user()->hasAnyRole(['admin', 'manager']))
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 py-4 text-sm font-medium">
                <a href="{{ route('game.edit', $game->id) }}" class="rounded-lg bg-[#313545] px-5 py-3 text-white hover:bg-slate-900">Изменить</a>
                @if(auth()->user()->hasRole('admin'))
                <button wire:click="delete" wire:confirm="Удалить запись?" class="rounded-lg px-4 py-3 text-rose-700 hover:bg-rose-50">Удалить</button>
                @endif
            </div>
        @endif
    </section>
</main>

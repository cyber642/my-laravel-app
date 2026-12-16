<?php

use App\Livewire\Forms\GameForm;
use App\Models\Game;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $descending = false;

    public function delete($id)
    {
        GameForm::delete($id);
        $this->resetPage();
    }

    public function toggleSort()
    {
        $this->descending = !$this->descending;
        $this->resetPage();
    }

    #[Computed]
    public function games()
    {
        return Game::orderBy('name', $this->descending ? 'desc' : 'asc')->orderBy('id')->paginate(10);
    }
};
?>

<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-semibold tracking-tight">Игры</h1>
        <button wire:click="toggleSort" class="text-sm font-medium text-teal-700">По названию {{ $descending ? '↓' : '↑' }}</button>
        @if(auth()->user()->hasAnyRole(['admin', 'manager']))
            <a href="{{ route('game.create') }}" class="rounded-lg bg-[#313545] px-5 py-3 text-sm font-medium text-white hover:bg-slate-900">
                + Создать игру
            </a>
        @endif
    </div>
    <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white px-4 sm:px-6">
        @forelse($this->games as $game)
            <div wire:key="game-{{ $game->id }}" class="flex flex-wrap items-center gap-4 py-4">
                <a class="grid min-w-0 flex-1 items-center gap-1 break-words hover:text-teal-700 md:grid-cols-2 md:gap-4"
                   href="{{ route('game.show', $game->id) }}">
                    <span>
                        <strong class="block font-semibold">{{ $game->name }}</strong>
                        <span class="text-sm text-slate-500">{{ $game->genre }}</span>
                    </span>
                </a>
                @if(auth()->user()->hasAnyRole(['admin', 'manager']))
                    <a href="{{ route('game.edit', $game->id) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-teal-700 hover:bg-teal-50">Изменить</a>
                    <button wire:click="delete({{ $game->id }})" wire:confirm="Удалить игру и её привязки к компьютерам?"
                            class="text-sm font-medium text-rose-700 hover:underline">Удалить</button>
                @else
                    <a href="{{ route('game.show', $game->id) }}" class="text-sm text-teal-700 hover:underline">Открыть →</a>
                @endif
            </div>
        @empty
            <p class="py-8 text-center text-slate-500">Пока нет записей.</p>
        @endforelse
    </div>
    {{ $this->games->links('components.pagination') }}
</main>

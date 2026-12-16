<?php

use App\Models\PlaceBlock;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $descending = true;

    public function delete($id)
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        PlaceBlock::findOrFail($id)->delete();
        $this->resetPage();
    }

    public function toggleSort()
    {
        $this->descending = !$this->descending;
        $this->resetPage();
    }

    #[Computed]
    public function placeBlocks()
    {
        return PlaceBlock::with('place')->orderBy('start_at', $this->descending ? 'desc' : 'asc')->latest('id')->paginate(10);
    }
};
?>

<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-semibold tracking-tight">Блокировки</h1>
        <button wire:click="toggleSort" class="text-sm font-medium text-teal-700">По началу {{ $descending ? '↓' : '↑' }}</button>
        @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('placeBlock.create') }}" class="rounded-lg bg-[#313545] px-5 py-3 text-sm font-medium text-white hover:bg-slate-900">
                + Создать блокировку
            </a>
        @endif
    </div>
    <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white px-4 sm:px-6">
        @forelse($this->placeBlocks as $placeBlock)
            <div wire:key="placeBlock-{{ $placeBlock->id }}" class="flex flex-wrap items-center gap-4 py-4">
                <a class="grid min-w-0 flex-1 items-center gap-1 break-words hover:text-teal-700 md:grid-cols-2 md:gap-4"
                   href="{{ route('placeBlock.show', $placeBlock->id) }}">
                    <span>
                        <strong class="block font-semibold">Блокировка №{{ $placeBlock->id }} · ПК №{{ $placeBlock->place->number }}</strong>
                        <span class="text-sm text-slate-500">{{ $placeBlock->start_at->format('d.m.Y H:i') }} — {{ $placeBlock->end_at->format('d.m.Y H:i') }}</span>
                    </span>
                    <span class="text-sm text-slate-600 md:text-right">{{ $placeBlock->reason }}</span>
                </a>
                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('placeBlock.edit', $placeBlock->id) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-teal-700 hover:bg-teal-50">Изменить</a>
                    <button wire:click="delete({{ $placeBlock->id }})" wire:confirm="Удалить блокировку №{{ $placeBlock->id }}?"
                            class="text-sm font-medium text-rose-700 hover:underline">Удалить</button>
                @else
                    <a href="{{ route('placeBlock.show', $placeBlock->id) }}" class="text-sm text-teal-700 hover:underline">Открыть →</a>
                @endif
            </div>
        @empty
            <p class="py-8 text-center text-slate-500">Пока нет записей.</p>
        @endforelse
    </div>
    {{ $this->placeBlocks->links('components.pagination') }}
</main>

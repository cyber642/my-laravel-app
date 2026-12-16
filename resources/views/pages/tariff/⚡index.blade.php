<?php

use App\Models\Tariff;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $descending = false;

    public function toggleSort()
    {
        $this->descending = !$this->descending;
        $this->resetPage();
    }

    public $deleted = false;

    public function toggleDeleted()
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $this->deleted = !$this->deleted;
        $this->resetPage();
    }

    public function delete($id)
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        Tariff::findOrFail($id)->delete();
        $this->resetPage();
    }

    public function restore($id)
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        Tariff::onlyTrashed()->findOrFail($id)->restore();
        $this->resetPage();
    }

    #[Computed]
    public function tariffs()
    {
        $query = Tariff::query();
        if ($this->deleted) {
            abort_unless(auth()->user()->hasRole('admin'), 403);
            $query->onlyTrashed();
        }

        return $query->orderBy('price', $this->descending ? 'desc' : 'asc')->orderBy('name')->orderBy('id')->paginate(10);
    }
};
?>

<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-semibold tracking-tight">{{ $deleted ? 'Удалённые тарифы' : 'Тарифы' }}</h1>
        <button wire:click="toggleSort" class="text-sm font-medium text-teal-700">По цене {{ $descending ? '↓' : '↑' }}</button>
        @if(auth()->user()->hasRole('admin'))
            <button wire:click="toggleDeleted" class="text-sm font-medium text-teal-700">
                {{ $deleted ? '← К действующим' : 'Удалённые тарифы' }}
            </button>
            <a href="{{ route('tariff.create') }}" class="rounded-lg bg-[#313545] px-5 py-3 text-sm font-medium text-white hover:bg-slate-900">
                + Создать тариф
            </a>
        @endif
    </div>
    <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white px-4 sm:px-6">
        @forelse($this->tariffs as $tariff)
            <div wire:key="tariff-{{ $tariff->id }}" class="flex flex-wrap items-center gap-4 py-4">
                <a class="grid min-w-0 flex-1 items-center gap-1 break-words hover:text-teal-700 md:grid-cols-2 md:gap-4"
                   @unless($deleted) href="{{ route('tariff.show', $tariff->id) }}" @endunless>
                    <span>
                        <strong class="block font-semibold">{{ $tariff->name }}</strong>
                        <span class="text-sm text-slate-500">{{ $tariff->zone ? ($tariff->zone === 'vip' ? 'VIP-зал' : 'Основной зал') : 'Все залы' }}</span>
                    </span>
                    <span class="text-sm text-slate-600 md:text-right">{{ $tariff->price }} ₽/ч {{ $tariff->is_night ? '· 21:00–06:00' : '' }}</span>
                </a>
                @if(auth()->user()->hasRole('admin'))
                    @if($deleted)
                        <button wire:click="restore({{ $tariff->id }})" class="text-sm font-medium text-teal-700">Восстановить</button>
                    @else
                    <button wire:click="delete({{ $tariff->id }})" wire:confirm="Перенести тариф в удалённые?" class="text-sm text-rose-700">Удалить</button>
                    <a href="{{ route('tariff.edit', $tariff->id) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-teal-700 hover:bg-teal-50">Изменить</a>
                    @endif
                @else
                    <a href="{{ route('tariff.show', $tariff->id) }}" class="text-sm text-teal-700 hover:underline">Открыть →</a>
                @endif
            </div>
        @empty
            <p class="py-8 text-center text-slate-500">Пока нет записей.</p>
        @endforelse
    </div>
    {{ $this->tariffs->links('components.pagination') }}
</main>

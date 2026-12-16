<?php

use App\Livewire\Forms\PlaceForm;
use App\Models\Place;
use Livewire\Component;

new class extends Component {
    public Place $place;

    public function delete()
    {
        PlaceForm::delete($this->place->id);

        return redirect()->route('place.index');
    }
};
?>

<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
    <a href="{{ route('place.index') }}" class="text-sm font-medium text-teal-700 hover:underline">← Места</a>
    <h1 class="mb-6 mt-3 break-words text-2xl font-semibold tracking-tight sm:text-3xl">ПК №{{ $place->number }}</h1>
    <section class="rounded-2xl border border-slate-200 bg-white px-5 py-3 sm:px-8">
        <dl class="divide-y divide-slate-100">
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Зал</dt>
                <dd class="min-w-0 break-words font-medium">{{ $place->zone === 'vip' ? 'VIP-зал' : 'Основной зал' }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Процессор</dt>
                <dd class="min-w-0 break-words font-medium">{{ $place->cpu }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Видеокарта</dt>
                <dd class="min-w-0 break-words font-medium">{{ $place->gpu }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Оперативная память</dt>
                <dd class="min-w-0 break-words font-medium">{{ $place->ram_gb }} ГБ</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Статус</dt>
                <dd class="min-w-0 break-words font-medium">{{ ['available'=>'Доступно', 'occupied'=>'Занято', 'maintenance'=>'На обслуживании'][$place->currentStatus()] }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Игры</dt>
                <dd class="min-w-0 break-words font-medium">{{ $place->games->sortBy('name')->pluck('name')->join(', ') ?: 'Нет игр' }}</dd>
            </div>
        </dl>
        @error('delete')
            <p class="py-2 text-sm text-rose-700">{{ $message }}</p>
        @enderror
        @if(auth()->user()->hasRole('admin'))
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 py-4 text-sm font-medium">
                <a href="{{ route('place.edit', $place->id) }}" class="rounded-lg bg-[#313545] px-5 py-3 text-white hover:bg-slate-900">Изменить</a>
                <button wire:click="delete" wire:confirm="Удалить место?" class="rounded-lg px-4 py-3 text-rose-700 hover:bg-rose-50">Удалить</button>
            </div>
        @endif
    </section>
</main>

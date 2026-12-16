<?php

use App\Models\Tariff;
use Livewire\Component;

new class extends Component {
    public Tariff $tariff;

    public function delete()
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        $this->tariff->delete();
        return redirect()->route('tariff.index');
    }
};
?>

<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
    <a href="{{ route('tariff.index') }}" class="text-sm font-medium text-teal-700 hover:underline">← Тарифы</a>
    <h1 class="mb-6 mt-3 break-words text-2xl font-semibold tracking-tight sm:text-3xl">{{ $tariff->name }}</h1>
    <section class="rounded-2xl border border-slate-200 bg-white px-5 py-3 sm:px-8">
        <dl class="divide-y divide-slate-100">
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Цена за час</dt>
                <dd class="min-w-0 break-words font-medium">{{ $tariff->price }} ₽ {{ $tariff->is_night ? '· 21:00–06:00' : '' }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Описание</dt>
                <dd class="min-w-0 break-words font-medium">{{ $tariff->description }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Зал</dt>
                <dd class="min-w-0 break-words font-medium">{{ $tariff->zone ? ($tariff->zone === 'vip' ? 'VIP-зал' : 'Основной зал') : 'Все залы' }}</dd>
            </div>
        </dl>
        @if(auth()->user()->hasRole('admin'))
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 py-4 text-sm font-medium">
                <a href="{{ route('tariff.edit', $tariff->id) }}" class="rounded-lg bg-[#313545] px-5 py-3 text-white hover:bg-slate-900">Изменить</a>
                <button wire:click="delete" wire:confirm="Удалить запись?" class="rounded-lg px-4 py-3 text-rose-700 hover:bg-rose-50">Удалить</button>
            </div>
        @endif
    </section>
</main>

<?php

use App\Models\Tariff;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public $tariffs = [];

    public function mount()
    {
        $this->tariffs = Tariff::all();
    }
};
?>

<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-semibold tracking-tight">Тарифы</h1>
        @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('tariff.create') }}" class="rounded-lg bg-[#313545] px-5 py-3 text-sm font-medium text-white hover:bg-slate-900">
                + Создать тариф
            </a>
        @endif
    </div>
    <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white px-4 sm:px-6">
        @forelse($tariffs as $tariff)
            <div class="flex items-center gap-4 py-4">
                <a class="grid min-w-0 flex-1 items-center gap-1 break-words hover:text-teal-700 md:grid-cols-2 md:gap-4"
                   href="{{ route('tariff.show', $tariff->id) }}">
                    <span>
                        <strong class="block font-semibold">{{ $tariff->name }}</strong>
                        <span class="text-sm text-slate-500">{{ $tariff->zone ? ($tariff->zone === 'vip' ? 'VIP-зал' : 'Основной зал') : 'Все залы' }}</span>
                    </span>
                    <span class="text-sm text-slate-600 md:text-right">{{ $tariff->price }} ₽</span>
                </a>
                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('tariff.edit', $tariff->id) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-teal-700 hover:bg-teal-50">Изменить</a>
                @else
                    <a href="{{ route('tariff.show', $tariff->id) }}" class="text-sm text-teal-700 hover:underline">Открыть →</a>
                @endif
            </div>
        @empty
            <p class="py-8 text-center text-slate-500">Пока нет записей.</p>
        @endforelse
    </div>
</main>

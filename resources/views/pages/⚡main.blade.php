<?php

use App\Models\Place;
use App\Models\Tariff;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $rooms = [];

    public function mount()
    {
        $this->rooms = Place::orderBy('zone')->orderBy('number')->get(['id', 'zone', 'cpu', 'gpu', 'ram_gb'])
            ->toBase()->groupBy('zone');
    }

    #[Computed]
    public function tariffs()
    {
        return Tariff::where('status', 'available')->orderBy('price')->orderBy('id')
            ->paginate(8, ['*'], 'tariffs');
    }
};
?>

<main class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-6xl space-y-9 px-4 py-6 sm:px-6 sm:py-8">
        <section class="relative isolate overflow-hidden rounded-2xl bg-slate-900 px-6 py-12 text-white sm:px-12 sm:py-16">
            <img class="absolute inset-0 -z-10 h-full w-full object-cover object-center opacity-60 sm:opacity-100"
                 src="{{ asset('images/club.png') }}" alt="">
            <p class="text-sm font-medium uppercase tracking-widest text-teal-200">Компьютерный клуб</p>
            <h1 class="mt-3 text-5xl font-bold tracking-tight sm:text-6xl">Cyber Club</h1>
            <a href="{{ route('booking.map') }}" class="mt-8 inline-flex items-center gap-5 rounded-lg bg-teal-300 px-5 py-3 font-semibold text-slate-900 hover:bg-teal-200">
                Выбрать место <span aria-hidden="true">→</span>
            </a>
        </section>

        <section>
            <h2 class="mb-4 text-2xl font-semibold tracking-tight">Игровые залы</h2>
            <div class="grid gap-5 md:grid-cols-2">
                @forelse($rooms as $zone => $places)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="flex items-center gap-3 text-xl font-semibold">
                                <svg class="h-6 w-6 text-teal-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <rect x="2" y="3" width="20" height="14" rx="2"/><path d="M12 17v4M7 21h10"/>
                                </svg>
                                {{ $zone === 'vip' ? 'VIP-зал' : 'Основной зал' }}
                            </h3>
                            <span class="text-sm text-slate-500">{{ $places->count() }} ПК</span>
                        </div>
                        <dl class="divide-y divide-slate-100 text-sm">
                            @foreach(['cpu' => 'Процессор', 'gpu' => 'Видеокарта', 'ram_gb' => 'Память'] as $field => $label)
                                <div class="flex items-baseline justify-between gap-4 py-3">
                                    <dt class="text-slate-500">{{ $label }}</dt>
                                    <dd class="text-right font-medium">
                                        {{ $places->pluck($field)->filter()->unique()->sort()->implode(' / ') ?: '—' }}{{ $field === 'ram_gb' && $places->pluck($field)->filter()->isNotEmpty() ? ' ГБ' : '' }}
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                        <a class="mt-3 inline-block text-sm font-semibold text-teal-700 hover:underline" href="{{ route('booking.map', ['zone' => $zone]) }}">Выбрать ПК →</a>
                    </article>
                @empty
                    <p>Пока нет доступных залов.</p>
                @endforelse
            </div>
        </section>

        <section class="pb-8">
            <h2 class="mb-4 text-2xl font-semibold tracking-tight">Тарифы</h2>
            <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white px-4 sm:px-6">
                @forelse($this->tariffs as $tariff)
                    <div class="grid grid-cols-[1fr_auto] items-center gap-x-3 py-4 sm:grid-cols-3">
                        <h3 class="break-words font-medium">{{ $tariff->name }} {{ $tariff->is_night ? '· 21:00–06:00' : '' }}</h3>
                        <span class="text-sm text-slate-500 max-sm:row-start-2">{{ ['vip' => 'VIP-зал', 'main' => 'Основной зал'][$tariff->zone] ?? 'Оба зала' }}</span>
                        <span class="text-right font-semibold tabular-nums">{{ $tariff->price + 0 }} ₽/ч</span>
                    </div>
                @empty
                    <p class="py-4">Доступных тарифов пока нет.</p>
                @endforelse
            </div>
            {{ $this->tariffs->links('components.pagination') }}
        </section>
    </div>
</main>

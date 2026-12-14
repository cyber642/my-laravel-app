<?php

use App\Livewire\Forms\BookingForm;
use App\Models\Place;
use App\Models\Tariff;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

new #[Layout('layouts.main')] class extends Component {
    public BookingForm $form;
    #[Locked] public ?int $placeId = null;
    #[Locked] public string $date;
    #[Locked] public ?int $hour = null;
    #[Locked] public ?int $minutes = null;
    public int $duration = 1;
    public int $durationMinutes = 0;
    #[Locked] public string $month;
    public $tariffId;

    public function mount()
    {
        $this->date = today()->toDateString();
        $this->month = today()->startOfMonth()->toDateString();
        $zone = request('zone');
        $this->placeId = Place::when(in_array($zone, ['main', 'vip'], true),
            fn ($query) => $query->where('zone', $zone))
            ->withExists('games')
            ->orderByRaw("status = 'available' desc")
            ->orderByDesc('games_exists')->orderBy('number')->first()?->id;
    }

    #[Computed]
    public function place()
    {
        return Place::find($this->placeId);
    }

    #[Computed]
    public function tariffs()
    {
        return Tariff::where('status', 'available')
            ->where(fn ($query) => $query->whereNull('zone')->orWhere('zone', '')->orWhere('zone', $this->place?->zone))
            ->orderBy('price')->get();
    }

    public function selectPlace(int $id)
    {
        $this->placeId = $id;
        $this->tariffId = null;
        $this->clearTime();
    }

    public function changeMonth(int $step)
    {
        abort_unless(in_array($step, [-1, 1]), 422);
        $month = Carbon::parse($this->month)->addMonths($step);
        if ($month >= today()->startOfMonth() && $month->year <= 9999) {
            $this->month = $month->toDateString();
        }
    }

    public function selectToday()
    {
        $this->month = today()->startOfMonth()->toDateString();
        $this->selectDay(today()->day);
    }

    public function selectDay(int $day)
    {
        $date = Carbon::parse($this->month);
        abort_unless($day >= 1 && $day <= $date->daysInMonth, 422);
        $date->day($day);
        if ($date->isBefore(today())) {
            $this->addError('date', 'Выберите сегодня или будущую дату.');
            return;
        }

        $this->date = $date->toDateString();
        $this->clearTime();
    }

    public function updated($field)
    {
        if (in_array($field, ['duration', 'durationMinutes'])) {
            if ($this->duration === 4) {
                $this->durationMinutes = 0;
            } elseif ($this->duration === 0 && $this->durationMinutes === 0) {
                $this->durationMinutes = 10;
            }
            $this->clearTime();
        }
    }

    #[Computed]
    public function lengthInMinutes()
    {
        return $this->duration * 60 + $this->durationMinutes;
    }

    private function clearTime()
    {
        $this->hour = null;
        $this->minutes = null;
        $this->resetValidation();
    }

    // Два запроса на весь день, включая сеансы, переходящие через полночь.
    #[Computed]
    public function timeSlots()
    {
        abort_unless(in_array($this->durationMinutes, range(0, 50, 10), true)
            && $this->lengthInMinutes >= 10 && $this->lengthInMinutes <= 240, 422);
        $day = Carbon::parse($this->date);
        $cleaning = Place::CLEANING_MINUTES;
        $until = $day->copy()->addDay()->addMinutes($this->lengthInMinutes)->addMinutes($cleaning);
        $bookings = $this->place->bookings()->where('status', '!=', 'cancelled')
            ->where('starts_at', '<', $until)->where('ends_at', '>', $day->copy()->subMinutes($cleaning))
            ->get(['starts_at', 'ends_at']);
        $blocks = $this->place->blocks()->where('start_at', '<', $until)
            ->where('end_at', '>', $day)->get(['start_at', 'end_at']);

        $slots = [];
        for ($offset = 0; $offset < 1440; $offset += 10) {
            $start = $day->copy()->addMinutes($offset);
            $end = $start->copy()->addMinutes($this->lengthInMinutes)->addMinutes($cleaning);
            $before = $start->copy()->subMinutes($cleaning);
            $busy = $this->place->status !== 'available'
                || $bookings->contains(fn ($booking) => $booking->starts_at < $end && $booking->ends_at > $before)
                || $blocks->contains(fn ($block) => $block->start_at < $end && $block->end_at > $start);

            $slots[$start->hour][$start->minute] = $start->isPast() ? 'Прошло' : ($busy ? 'Занято' : 'Свободно');
        }
        return $slots;
    }

    #[Computed]
    public function hours()
    {
        $hours = [];
        foreach ($this->timeSlots as $hour => $slots) {
            // Час доступен, пока в нём есть хотя бы один свободный старт.
            $hours[$hour] = in_array('Свободно', $slots, true)
                ? 'Свободно'
                : (in_array('Занято', $slots, true) ? 'Занято' : 'Прошло');
        }
        return $hours;
    }

    public function selectHour(int $hour)
    {
        $this->clearTime();
        if ($this->place && ($this->hours[$hour] ?? null) === 'Свободно') {
            $this->hour = $hour;
        } else {
            $this->addError('hour', 'Это время уже недоступно.');
        }
    }

    public function selectMinute(int $minute)
    {
        $this->resetValidation();
        $this->minutes = null;
        if ($this->place && $this->hour !== null && ($this->timeSlots[$this->hour][$minute] ?? null) === 'Свободно') {
            $this->minutes = $minute;
        } else {
            $this->addError('hour', 'Выберите свободное время.');
        }
    }

    public function login()
    {
        session()->put('url.intended', route('booking.map'));
        return redirect()->route('login');
    }

    public function book()
    {
        abort_unless(auth()->check(), 403);
        $this->resetValidation();
        if (!$this->place || $this->hour === null || $this->minutes === null
            || ($this->timeSlots[$this->hour][$this->minutes] ?? null) !== 'Свободно') {
            $this->addError('hour', 'Выберите свободное время.');
            return;
        }
        $this->validate(['tariffId' => 'required|integer'], ['tariffId.required' => 'Выберите тариф.']);
        if (!$this->tariffs->contains('id', $this->tariffId)) {
            $this->addError('tariffId', 'Выберите доступный тариф для этого зала.');
            return;
        }

        $start = Carbon::parse($this->date)->setTime($this->hour, $this->minutes);
        $this->form->booking = null;
        $this->form->user_id = auth()->id();
        $this->form->status = 'confirmed';
        $this->form->place_id = $this->placeId;
        $this->form->tariff_id = $this->tariffId;
        $this->form->starts_at = $start->toDateTimeString();
        $this->form->ends_at = $start->copy()->addMinutes($this->lengthInMinutes)->toDateTimeString();
        $this->form->store();

        session()->flash('bookingCreated', 'Бронь подтверждена. ПК №'.$this->place->number.' на '.$start->format('d.m в H:i'));
        return redirect()->route('userProfile');
    }

    public function with()
    {
        return [
            'rooms' => Place::orderBy('zone')->orderBy('number')->get(['id','number','zone','status'])->groupBy('zone'),
            'place' => $this->place,
            'day' => Carbon::parse($this->date),
            'month' => Carbon::parse($this->month)->locale('ru'),
        ];
    }
};
?>

<main class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        <h1 class="mb-6 text-3xl font-semibold tracking-tight">Бронирование</h1>
        <div class="grid items-start gap-6 lg:grid-cols-[1.25fr_1fr]">
            <section class="space-y-6">
                <div class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                    @forelse($rooms as $zone => $places)
                        <div>
                            <h2 class="mb-3 text-lg font-semibold">{{ $zone === 'vip' ? 'VIP-зал' : 'Основной зал' }}</h2>
                            <div class="grid grid-cols-4 gap-2 sm:grid-cols-8 lg:grid-cols-6 xl:grid-cols-8">
                                @foreach($places as $pc)
                                    <button wire:key="pc-{{ $pc->id }}" wire:click="selectPlace({{ $pc->id }})"
                                        aria-pressed="{{ $pc->id === $placeId ? 'true' : 'false' }}"
                                        @class(['flex flex-col items-center gap-1 rounded-lg border py-2 text-sm font-medium',
                                            'border-teal-700 bg-teal-700 text-white' => $pc->id === $placeId,
                                            'border-slate-200 hover:border-teal-600' => $pc->id !== $placeId,
                                            'bg-slate-100 text-slate-500' => $pc->status !== 'available' && $pc->id !== $placeId])>
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                            <rect x="2" y="3" width="20" height="14" rx="2"/><path d="M12 17v4M7 21h10"/>
                                        </svg>
                                        №{{ $pc->number }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p>Пока нет мест.</p>
                    @endforelse
                </div>
                @if($place)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                        <h2 class="text-xl font-semibold">ПК №{{ $place->number }} · {{ $place->zone === 'vip' ? 'VIP-зал' : 'Основной зал' }}</h2>
                        <p class="mt-2 text-sm text-slate-600">{{ collect([$place->cpu, $place->gpu, $place->ram_gb ? $place->ram_gb.' ГБ' : null])->filter()->implode(' · ') }}</p>
                        <h3 class="mb-3 mt-6 font-semibold">Игры на этом ПК</h3>
                        <div class="flex flex-wrap gap-2 text-sm">
                            @forelse($place->games->sortBy('name') as $game)
                                <span class="rounded-lg bg-slate-100 px-3 py-2">{{ $game->name }}</span>
                            @empty
                                <p class="text-slate-500">Список игр пока не добавлен.</p>
                            @endforelse
                        </div>
                    </div>
                @endif
            </section>
            @if($place)
                <section class="min-w-0 space-y-5 rounded-2xl border border-slate-200 bg-white p-4 text-sm sm:p-6">
                    <h2 class="text-xl font-semibold">Дата и время · ПК №{{ $place->number }}</h2>
                    @if($place->status !== 'available')
                        <p>{{ $place->status === 'maintenance' ? 'ПК на обслуживании.' : 'Место занято.' }} Выберите другой компьютер.</p>
                    @else
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <button wire:click="changeMonth(-1)" @disabled($month->isCurrentMonth())
                                            aria-label="Предыдущий месяц" class="rounded-lg px-2 py-1 hover:bg-slate-100 disabled:text-slate-300">←</button>
                                    <h3 class="font-semibold capitalize">{{ $month->isoFormat('MMMM YYYY') }}</h3>
                                    <button wire:click="changeMonth(1)" aria-label="Следующий месяц"
                                            class="rounded-lg px-2 py-1 hover:bg-slate-100">→</button>
                                </div>
                                <button wire:click="selectToday" class="font-medium text-teal-700 hover:underline">Сегодня</button>
                            </div>
                            <div class="grid grid-cols-7 gap-1 text-center" wire:key="month-{{ $month->format('Y-m') }}">
                                @foreach(['Пн','Вт','Ср','Чт','Пт','Сб','Вс'] as $weekday)
                                    <span class="pb-1 text-xs text-slate-500">{{ $weekday }}</span>
                                @endforeach
                                @for($i = 1; $i < $month->dayOfWeekIso; $i++)
                                    <span></span>
                                @endfor
                                @for($i = 1; $i <= $month->daysInMonth; $i++)
                                    @php($dateOption = $month->copy()->day($i))
                                    <button wire:click="selectDay({{ $i }})" @disabled($dateOption->isBefore(today()))
                                            aria-pressed="{{ $dateOption->isSameDay($day) ? 'true' : 'false' }}"
                                            @class(['rounded-lg py-1.5 tabular-nums disabled:text-slate-300',
                                                'bg-[#313545] font-semibold text-white' => $dateOption->isSameDay($day),
                                                'enabled:hover:bg-teal-50' => !$dateOption->isSameDay($day),
                                                'ring-1 ring-inset ring-teal-500' => $dateOption->isToday()])>
                                        {{ $i }}
                                    </button>
                                @endfor
                            </div>
                        </div>
                        <fieldset class="border-t border-slate-100 pt-3">
                            <legend class="pr-3 font-semibold">Длительность</legend>
                            <div class="grid grid-cols-2 gap-3">
                                <label>Часы
                                    <select wire:model.live.number="duration" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                                        @foreach(range(0, 4) as $length)
                                            <option value="{{ $length }}">{{ $length }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label>Минуты
                                    <select wire:model.live.number="durationMinutes" wire:key="duration-{{ $duration }}"
                                            @disabled($duration === 4) class="mt-1 w-full rounded-lg border-slate-300 text-sm disabled:bg-slate-100">
                                        @foreach(range(0, 50, 10) as $minute)
                                            <option value="{{ $minute }}" @disabled($duration === 0 && $minute === 0)>{{ sprintf('%02d', $minute) }}</option>
                                        @endforeach
                                    </select>
                                </label>
                            </div>
                        </fieldset>
                        <div>
                            <h3 class="mb-3 font-semibold">Начало сеанса · {{ $day->locale('ru')->isoFormat('D MMMM YYYY') }}</h3>
                            <p class="mb-2 text-slate-600">Часы</p>
                            <div class="grid grid-cols-4 gap-1.5 sm:grid-cols-6">
                                @foreach($this->hours as $h => $state)
                                    <button wire:click="selectHour({{ $h }})" aria-pressed="{{ $hour === $h ? 'true' : 'false' }}" @disabled($state !== 'Свободно') title="{{ $state }}"
                                        @class(['rounded-md py-2 text-xs font-medium tabular-nums sm:text-sm',
                                            'bg-slate-50 text-slate-400' => $state === 'Прошло',
                                            'bg-rose-50 text-rose-700 line-through' => $state === 'Занято',
                                            'bg-teal-700 text-white' => $state === 'Свободно' && $hour === $h,
                                            'bg-teal-50 text-teal-800 hover:bg-teal-100' => $state === 'Свободно' && $hour !== $h])>
                                        {{ sprintf('%02d', $h) }}
                                    </button>
                                @endforeach
                            </div>
                            @if($hour !== null)
                                <div wire:key="minutes-{{ $hour }}" class="mt-4">
                                    <p class="mb-2 text-slate-600">Минуты</p>
                                    <div class="grid grid-cols-3 gap-1.5 sm:grid-cols-6">
                                        @foreach($this->timeSlots[$hour] as $minute => $state)
                                            <button wire:click="selectMinute({{ $minute }})" title="{{ $state }}"
                                                    aria-pressed="{{ $minutes === $minute ? 'true' : 'false' }}" @disabled($state !== 'Свободно')
                                                    @class(['rounded-md py-2 font-medium tabular-nums',
                                                        'bg-slate-50 text-slate-400' => $state === 'Прошло',
                                                        'bg-rose-50 text-rose-700 line-through' => $state === 'Занято',
                                                        'bg-teal-700 text-white' => $state === 'Свободно' && $minutes === $minute,
                                                        'bg-teal-50 text-teal-800 hover:bg-teal-100' => $state === 'Свободно' && $minutes !== $minute])>
                                                {{ sprintf('%02d:%02d', $hour, $minute) }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            <p class="mt-3 flex gap-4 text-xs"><span class="text-teal-700">● Свободно</span><span class="text-rose-700">● Занято</span><span class="text-slate-500">● Прошло</span></p>
                            <p class="mt-2 text-xs text-slate-500">Учтены длительность сеанса и {{ \App\Models\Place::CLEANING_MINUTES }} минут на уборку.</p>
                        </div>
                        <label class="block">Тариф
                            <select wire:key="tariffs-{{ $placeId }}" wire:model="tariffId" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                                <option value="">Выберите тариф</option>
                                @foreach($this->tariffs as $tariff)
                                    <option value="{{ $tariff->id }}">{{ $tariff->name }} · {{ $tariff->price + 0 }} ₽</option>
                                @endforeach
                            </select>
                        </label>
                        @if($hour !== null && $minutes !== null && $this->timeSlots[$hour][$minutes] === 'Свободно')
                            @php($start = $day->copy()->setTime($hour, $minutes))
                            <p class="font-medium">{{ $start->format('d.m H:i') }} — {{ $start->copy()->addMinutes($this->lengthInMinutes)->format('d.m H:i') }}</p>
                        @endif
                        @if($errors->any())
                            <p role="alert" class="text-rose-700">{{ $errors->first() }}</p>
                        @endif
                        @auth
                            @if($this->tariffs->isEmpty())
                                <p>Для зала пока нет тарифов.</p>
                            @else
                                <button wire:click="book" wire:loading.attr="disabled" class="w-full rounded-lg bg-[#313545] py-3 font-semibold text-white hover:bg-slate-900 disabled:opacity-60">Забронировать</button>
                            @endif
                        @else
                            <button wire:click="login" class="w-full rounded-lg bg-[#313545] py-3 font-semibold text-white">Войти для бронирования</button>
                        @endauth
                    @endif
                </section>
            @endif
        </div>
    </div>
</main>

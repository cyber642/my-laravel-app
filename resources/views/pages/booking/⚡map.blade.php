<?php

use App\Livewire\Forms\BookingForm;
use App\Models\Place;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public BookingForm $form;
    public array $places = [];
    public ?Place $place = null;
    #[Locked] public ?int $price = null;

    public function mount()
    {
        $places = Place::orderBy('number')->get();
        $this->places = $places->map->only(['id', 'number', 'zone', 'status'])->all();

        $available = $places->where('status', 'available');
        $zone = request('zone');
        $this->place = in_array($zone, ['main', 'vip'], true)
            ? $available->firstWhere('zone', $zone)
            : $available->first();
        $this->form->place_id = $this->place?->id;
    }

    public function updatedFormPlaceId()
    {
        $this->resetValidation();
        $this->resetPage('schedule');
        $this->place = Place::find((int) $this->form->place_id);
        $this->form->tariff_id = null;
        $this->price = null;
    }

    public function updatedFormTariffId()
    {
        $this->resetValidation();
        $this->price = $this->tariffs->find($this->form->tariff_id)?->price;
    }

    public function updated($property)
    {
        if (in_array($property, ['form.starts_at', 'form.ends_at']) && !$this->tariffs->contains($this->form->tariff_id)) {
            $this->form->tariff_id = null;
            $this->price = null;
        }
    }

    public function book()
    {
        abort_unless(auth()->check(), 403);
        if ($this->price === null) {
            $this->addError('form.tariff_id', 'Выберите тариф.');
            return;
        }

        $this->form->booking = null;
        $this->form->user_id = auth()->id();
        $this->form->status = 'confirmed';

        $total = $this->form->store($this->price);

        session()->flash('bookingCreated', 'Бронь подтверждена. Оплачено из кошелька '.$total.' ₽.');
        return redirect()->route('userProfile');
    }

    #[Computed]
    public function schedule()
    {
        $bookings = $this->place->bookings()->where('status', '!=', 'cancelled')
            ->where('ends_at', '>', now()->subMinutes(Place::CLEANING_MINUTES))
            ->selectRaw("id, starts_at, ends_at, 'booking' as kind");

        $blocks = $this->place->blocks()->where('end_at', '>', now())
            ->selectRaw("id, start_at, end_at, 'block' as kind");


        return DB::query()->fromSub($bookings->unionAll($blocks), 'schedule')
            ->orderBy('starts_at')->orderBy('kind')->orderBy('id')
            ->paginate(8, ['*'], 'schedule')
            ->through(function ($item) {
                $item->start = Carbon::parse($item->starts_at);
                $item->end = Carbon::parse($item->ends_at);
                $item->label = $item->kind === 'booking'
                    ? 'Бронь · уборка до '.$item->end->copy()->addMinutes(Place::CLEANING_MINUTES)->format('H:i')
                    : 'Обслуживание';

                return $item;
            });
    }

    #[Computed]
    public function tariffs()
    {
        return $this->form->availableTariffs($this->place?->zone)->get();
    }
};
?>

<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
    <h1 class="mb-6 text-3xl font-semibold tracking-tight">Бронирование</h1>
    <form wire:submit="book" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="text-sm font-medium sm:col-span-2">Место
                <select wire:model.live="form.place_id" class="mt-2 block w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    <option value="">Выберите компьютер</option>
                    @foreach($places as $pc)
                        <option value="{{ $pc['id'] }}" @disabled($pc['status'] !== 'available')>
                            ПК №{{ $pc['number'] }} · {{ $pc['zone'] === 'vip' ? 'VIP' : 'Основной зал' }}
                            {{ ['maintenance'=>'· На обслуживании', 'occupied'=>'· Занято'][$pc['status']] ?? '' }}
                        </option>
                    @endforeach
                </select>
            </label>
            <x-admin.field name="starts_at" label="Начало" type="datetime-local" :live="true" />
            <x-admin.field name="ends_at" label="Окончание" type="datetime-local" :live="true" />
            <label class="text-sm font-medium sm:col-span-2">Тариф за час
                <select wire:model.live="form.tariff_id" wire:key="tariffs-{{ $place?->id }}-{{ $this->tariffs->pluck('id')->join('-') }}" class="mt-2 block w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    <option value="">Выберите тариф</option>
                    @foreach($this->tariffs as $tariff)
                        <option value="{{ $tariff->id }}">{{ $tariff->name }} · {{ $tariff->price }} ₽/ч</option>
                    @endforeach
                </select>
            </label>
        </div>
        @php($total = $form->totalPrice($price))
        @if($total !== null)
            <p class="font-semibold">Итого · {{ $total }} ₽</p>
        @endif
        @if($place)
            <div class="text-sm text-slate-600">
                <p>{{ $place->cpu }} · {{ $place->gpu }} · {{ $place->ram_gb }} ГБ</p>
                <p class="mt-1">Сеанс от 1 до 8 часов. Ночной тариф доступен с 21:00 до 06:00.</p>
                <p class="mt-1">Игры на ПК — {{ $place->games->sortBy('name')->pluck('name')->join(', ') ?: 'список пока пуст' }}</p>
            </div>
        @endif
        @foreach(['form.place_id', 'form.tariff_id', 'payment'] as $field)
            @error($field)
                <p role="alert" class="text-sm text-rose-700">{{ $message }}</p>
            @enderror
        @endforeach
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
            @auth
                <span class="text-sm">Баланс · {{ number_format(auth()->user()->wallet->balanceFloat, 2, ',', ' ') }} ₽</span>
                <button wire:loading.attr="disabled" @disabled(!$place || $price === null)
                        class="rounded-lg bg-[#313545] px-5 py-3 text-sm font-medium text-white disabled:opacity-50">
                    Забронировать {{ $total !== null ? 'за '.$total.' ₽' : '' }}
                </button>
            @else
                <a class="rounded-lg bg-[#313545] px-5 py-3 text-sm text-white" href="{{ route('login') }}">Войти для бронирования</a>
            @endauth
        </div>
    </form>
    @if($place)
        <section class="mt-7" wire:key="schedule-{{ $place->id }}">
            <h2 class="text-xl font-semibold">Занятое время · ПК №{{ $place->number }}</h2>
            <p class="mt-1 text-sm text-slate-500">После каждой брони нужно ещё {{ \App\Models\Place::CLEANING_MINUTES }} минут на уборку.</p>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @forelse($this->schedule as $item)
                    <div class="rounded-xl border border-slate-200 bg-white p-4 text-sm">
                        <p class="font-semibold">{{ $item->start->format('d.m.Y H:i') }} — {{ $item->end->format('d.m.Y H:i') }}</p>
                        <p class="mt-1 text-slate-600">{{ $item->label }}</p>
                    </div>
                @empty
                    <p class="text-sm text-teal-700">Предстоящих броней и блокировок нет.</p>
                @endforelse
            </div>
            {{ $this->schedule->links('components.pagination') }}
        </section>
    @endif
</main>

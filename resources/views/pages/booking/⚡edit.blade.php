<?php

use App\Livewire\Forms\BookingForm;
use App\Models\Booking;
use App\Models\Place;
use Livewire\Attributes\Computed;
use App\Models\User;
use Livewire\Component;

new class extends Component {
    public Booking $booking;
    public BookingForm $form;
    public $users = [];
    public $places = [];

    #[Computed]
    public function tariffs()
    {
        $zone = $this->places->find($this->form->place_id)?->zone;

        return $this->form->availableTariffs($zone)->get();
    }

    public function updated($property)
    {
        if (in_array($property, ['form.place_id', 'form.starts_at', 'form.ends_at']) && !$this->tariffs->contains($this->form->tariff_id)) {
            $this->form->tariff_id = null;
        }
    }

    public function mount()
    {
        $this->users = User::orderBy('name')->orderBy('id')->get();
        $this->places = Place::orderBy('number')->get();

        $this->form->user_id = $this->booking->user_id;
        $this->form->place_id = $this->booking->place_id;
        $this->form->tariff_id = $this->booking->tariff_id;
        $this->form->starts_at = $this->booking->starts_at
            ->format('Y-m-d\TH:i');
        $this->form->ends_at = $this->booking->ends_at
            ->format('Y-m-d\TH:i');
        $this->form->status = $this->booking->status;
        $this->form->booking = $this->booking;
    }

    public function update()
    {
        $this->form->update();

        return redirect()->route('booking.show', $this->booking->id);
    }
};
?>

<x-admin.form title="Редактирование бронирования" section="Бронирования"
              :back="route('booking.index')" action="update">
    @if($booking->paid_amount !== null)
        <p class="sm:col-span-2 text-sm text-slate-600">
            ПК №{{ $booking->place->number }} · {{ $booking->starts_at->format('d.m.Y H:i') }} · {{ $booking->user->name }}.
            {{ $booking->refunded_at ? 'Бронь отменена. Деньги возвращены.' : 'При отмене подтверждённой брони на кошелёк вернётся '.$booking->paid_amount.' ₽.' }}
        </p>
    @else
    <x-admin.field name="user_id" label="Пользователь" type="select">
        <option value="">Выберите пользователя</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }} · {{ $user->email }}</option>
        @endforeach
    </x-admin.field>
    <x-admin.field name="place_id" :live="true" label="Место" type="select">
        <option value="">Выберите место</option>
        @foreach($places as $place)
            <option value="{{ $place->id }}">ПК №{{ $place->number }} · {{ $place->zone === 'vip' ? 'VIP' : 'Основной зал' }}</option>
        @endforeach
    </x-admin.field>
    <x-admin.field name="starts_at" label="Начало" type="datetime-local" :live="true" />
    <x-admin.field name="ends_at" label="Окончание" type="datetime-local" :live="true" />
    <x-admin.field name="tariff_id" :live="true" label="Тариф за час" type="select">
        <option value="">Выберите тариф</option>
        @if($form->tariff_id == $booking->tariff_id && !$this->tariffs->contains($booking->tariff_id))
            <option value="{{ $booking->tariff_id }}">Текущий тариф №{{ $booking->tariff_id }} · архив</option>
        @endif
        @foreach($this->tariffs as $tariff)
            <option value="{{ $tariff->id }}">{{ $tariff->name }} · {{ $tariff->price }} ₽/ч · {{ $tariff->zone ?: 'Все залы' }}</option>
        @endforeach
    </x-admin.field>
    <div class="text-sm text-slate-600 sm:col-span-2">
        Сеанс от 1 до 8 часов. Ночной тариф доступен с 21:00 до 06:00.
        @php($total = $form->totalPrice($this->tariffs->find($form->tariff_id)?->price))
        @if($total !== null)
            <p class="mt-2 font-semibold">Итого · {{ $total }} ₽</p>
        @endif
    </div>
    @endif
    <x-admin.field name="status" label="Статус" type="select">
        <option value="confirmed">Подтверждено</option>
        <option value="completed" @disabled($booking->ends_at->isFuture())>Завершено</option>
        <option value="cancelled">Отменено</option>
    </x-admin.field>
</x-admin.form>

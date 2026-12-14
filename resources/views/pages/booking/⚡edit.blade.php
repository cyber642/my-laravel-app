<?php

use App\Livewire\Forms\BookingForm;
use App\Models\Booking;
use App\Models\Place;
use App\Models\Tariff;
use App\Models\User;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public Booking $booking;
    public BookingForm $form;
    public $users = [];
    public $tariffs = [];
    public $places = [];

    public function mount()
    {
        $this->users = User::all();
        $this->tariffs = Tariff::all();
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
    <x-admin.field name="user_id" label="Пользователь" type="select">
        <option value="">Выберите пользователя</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }} · {{ $user->email }}</option>
        @endforeach
    </x-admin.field>
    <x-admin.field name="place_id" label="Место" type="select">
        <option value="">Выберите место</option>
        @foreach($places as $place)
            <option value="{{ $place->id }}">ПК №{{ $place->number }} · {{ $place->zone === 'vip' ? 'VIP' : 'Основной зал' }}</option>
        @endforeach
    </x-admin.field>
    <x-admin.field name="starts_at" label="Начало" type="datetime-local" />
    <x-admin.field name="ends_at" label="Окончание" type="datetime-local" />
    <x-admin.field name="tariff_id" label="Тариф" type="select">
        <option value="">Выберите тариф</option>
        @foreach($tariffs as $tariff)
            <option value="{{ $tariff->id }}">{{ $tariff->name }} · {{ $tariff->price }} ₽ · {{ $tariff->zone ?: 'Все залы' }}</option>
        @endforeach
    </x-admin.field>
    <x-admin.field name="status" label="Статус" type="select">
        <option value="confirmed">Подтверждено</option>
        <option value="completed">Завершено</option>
        <option value="cancelled">Отменено</option>
    </x-admin.field>
</x-admin.form>

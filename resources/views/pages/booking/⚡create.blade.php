<?php

use App\Livewire\Forms\BookingForm;
use App\Models\Place;
use App\Models\Tariff;
use App\Models\User;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public BookingForm $form;
    public $users = [];
    public $tariffs = [];
    public $places = [];

    public function mount()
    {
        $this->users = User::all();
        $this->tariffs = Tariff::all();
        $this->places = Place::orderBy('number')->get();
    }

    public function save()
    {
        $this->form->store();

        return redirect()->route('booking.index');
    }
};
?>

<x-admin.form title="Создание бронирования" section="Бронирования"
              :back="route('booking.index')" action="save">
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

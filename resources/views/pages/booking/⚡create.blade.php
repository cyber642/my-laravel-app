<?php

use App\Livewire\Forms\BookingForm;
use App\Models\Place;
use Livewire\Attributes\Computed;
use App\Models\User;
use Livewire\Component;

new class extends Component {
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
    <x-admin.field name="status" label="Статус" type="select">
        <option value="confirmed">Подтверждено</option>
        <option value="cancelled">Отменено</option>
    </x-admin.field>
</x-admin.form>

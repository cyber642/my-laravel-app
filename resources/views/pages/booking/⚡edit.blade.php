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
        $this->places = Place::all();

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
        if(!$this->form->update()){
            return;
        }

        return redirect()->route('booking.show', $this->booking->id);
    }
};
?>

<div>
    <div class="mx-auto font-bold text-4xl text-center">
        <h1>Изменение бронирования</h1>
    </div>

    <div class="border rounded p-6 max-w-md mx-auto mt-4">
        <form wire:submit="update">
            <div class="mb-4">
                <label for="user_id" class="block">Пользователь</label>
                <select wire:model="form.user_id"
                        class="form-select @error('form.user_id') is-invalid @enderror"
                        id="user_id">
                    <option value="">Выберите</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('form.user_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="place_id" class="block">Место</label>
                <select wire:model="form.place_id"
                        class="form-select @error('form.place_id') is-invalid @enderror"
                        id="place_id">
                    <option value="">Выберите</option>
                    @foreach($places as $place)
                        <option value="{{ $place->id }}">
                            Место №{{ $place->number }} ({{ $place->zone }})
                        </option>
                    @endforeach
                </select>
                @error('form.place_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tariff_id" class="block">Тариф</label>
                <select wire:model="form.tariff_id"
                        class="form-select @error('form.tariff_id') is-invalid @enderror"
                        id="tariff_id">
                    <option value="">Выберите</option>
                    @foreach($tariffs as $tariff)
                        <option value="{{ $tariff->id }}">
                            {{ $tariff->name }}
                        </option>
                    @endforeach
                </select>
                @error('form.tariff_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="starts_at" class="block">Начало</label>
                <input type="datetime-local" wire:model="form.starts_at"
                       class="form-control @error('form.starts_at') is-invalid @enderror"
                       id="starts_at">
                @error('form.starts_at')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="ends_at" class="block">Окончание</label>
                <input type="datetime-local" wire:model="form.ends_at"
                       class="form-control @error('form.ends_at') is-invalid @enderror"
                       id="ends_at">
                @error('form.ends_at')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="status" class="block">Статус</label>
                <select wire:model="form.status"
                        class="form-select @error('form.status') is-invalid @enderror"
                        id="status">
                    <option value="confirmed">Подтверждено</option>
                    <option value="completed">Завершено</option>
                    <option value="cancelled">Отменено</option>
                </select>
                @error('form.status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-dark mt-3">Изменить</button>
            <a href="{{ route('booking.index') }}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
</div>

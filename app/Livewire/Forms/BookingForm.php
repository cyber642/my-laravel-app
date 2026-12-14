<?php

namespace App\Livewire\Forms;

use App\Models\Place;
use App\Models\PlaceBlock;
use Livewire\Form;
use App\Models\Booking;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingForm extends Form
{
    public ?Booking $booking = null;
    public $user_id;
    public $place_id;
    public $tariff_id;
    public $starts_at;
    public $ends_at;
    public $status = 'confirmed';

    public function rules()
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'place_id' => ['required', 'integer', 'exists:places,id'],
            'tariff_id' => ['required', 'integer', 'exists:tariffs,id'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'status' => ['required', 'in:confirmed,completed,cancelled'],
        ];
    }

    public function messages()
    {
        return [
            'starts_at.after_or_equal' => 'Начало бронирования не может быть раньше текущей даты и времени.',
        ];
    }

    private function checkPlaceStatus(Place $place)
    {
        if ($place->status === 'occupied') {
            throw ValidationException::withMessages([
                'form.place_id' => 'Место занято.',
            ]);
        }

        if ($place->status === 'maintenance'){
            throw ValidationException::withMessages([
                'form.place_id' => 'Место находится на обслуживании',
            ]);
        }
    }

    private function checkOverlap()
    {
        $start = Carbon::parse($this->starts_at)->subMinutes(Place::CLEANING_MINUTES);
        $end = Carbon::parse($this->ends_at)->addMinutes(Place::CLEANING_MINUTES);

        $bookings = Booking::where('place_id', $this->place_id)
            ->where('status', '!=', 'cancelled')
            ->where('starts_at', '<', $end)
            ->where('ends_at', '>', $start);

        if ($this->booking) {
            $bookings->where('id', '!=', $this->booking->id);
        }

        if ($bookings->exists()) {
            throw ValidationException::withMessages([
                'form.place_id' => 'Место уже забронировано или требуется время на уборку.',
            ]);
        }

        $blocks = PlaceBlock::where('place_id', $this->place_id)
            ->where('start_at', '<', $end)
            ->where('end_at', '>', $this->starts_at);

        if ($blocks->exists()) {
            throw ValidationException::withMessages([
                'form.place_id' => 'Место заблокировано на выбранное время.',
            ]);
        }
    }

    private function checkAvailability()
    {
        if ($this->status === 'cancelled') {
            return;
        }

        $place = Place::lockForUpdate()->findOrFail($this->place_id);

        $this->checkPlaceStatus($place);
        $this->checkOverlap();
    }

    public function store()
    {
        $rules = $this->rules();
        $rules['starts_at'] = ['required', 'date', 'after_or_equal:now'];

        $this->validate($rules);

        DB::transaction(function () {

            $this->checkAvailability();

            Booking::create([
                'user_id' => $this->user_id,
                'place_id' => $this->place_id,
                'tariff_id' => $this->tariff_id,
                'starts_at' => $this->starts_at,
                'ends_at' => $this->ends_at,
                'status' => $this->status,
            ]);
        });

        $this->reset();
    }

    public function update()
    {
        $this->validate();

        DB::transaction(function () {

            $this->checkAvailability();

            $this->booking->update([
                'user_id' => $this->user_id,
                'place_id' => $this->place_id,
                'tariff_id' => $this->tariff_id,
                'starts_at' => $this->starts_at,
                'ends_at' => $this->ends_at,
                'status' => $this->status,
            ]);
        });
    }
}

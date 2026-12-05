<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Booking;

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
            'starts_at' => ['required', 'date', 'after_or_equal:now'],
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

    public function store()
    {
        $this->validate();


        Booking::create([
            'user_id' => $this->user_id,
            'place_id' => $this->place_id,
            'tariff_id' => $this->tariff_id,
            'starts_at' => $this->starts_at,
            'ends_at' => $this->ends_at,
            'status' => $this->status,
        ]);

        $this->reset();
    }

    public function update()
    {
        $this->validate();


        $this->booking->update([
            'user_id' => $this->user_id,
            'place_id' => $this->place_id,
            'tariff_id' => $this->tariff_id,
            'starts_at' => $this->starts_at,
            'ends_at' => $this->ends_at,
            'status' => $this->status,
        ]);
    }


}

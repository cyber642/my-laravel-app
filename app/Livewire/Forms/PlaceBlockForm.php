<?php

namespace App\Livewire\Forms;

use App\Models\Booking;
use App\Models\Place;
use App\Models\PlaceBlock;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Form;

class PlaceBlockForm extends Form
{
    public ?PlaceBlock $placeBlock = null;
    public $place_id;
    public $start_at;
    public $end_at;
    public $reason;

    public function rules()
    {
        return [
            'place_id' => ['required', 'integer', 'exists:places,id'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'reason' => ['required', 'string', 'max:255'],
        ];
    }

    private function checkPlaceStatus(Place $place)
    {
        if ($place->status === 'occupied') {
            throw ValidationException::withMessages([
                'form.place_id' => 'Нельзя заблокировать занятое место.',
            ]);
        }
    }

    private function checkOverlap()
    {
        $start = Carbon::parse($this->start_at)->subMinutes(Place::CLEANING_MINUTES);

        $bookings = Booking::where('place_id', $this->place_id)
            ->where('status', '!=', 'cancelled')
            ->where('starts_at', '<', $this->end_at)
            ->where('ends_at', '>', $start);

        if ($bookings->exists()) {
            throw ValidationException::withMessages([
                'form.place_id' => 'Место уже забронировано или требуется время на уборку.',
            ]);
        }

        $blocks = PlaceBlock::where('place_id', $this->place_id)
            ->where('start_at', '<', $this->end_at)
            ->where('end_at', '>', $this->start_at);

        if ($this->placeBlock) {
            $blocks->where('id', '!=', $this->placeBlock->id);
        }

        if ($blocks->exists()) {
            throw ValidationException::withMessages([
                'form.place_id' => 'На это время уже есть блокировка места.',
            ]);
        }
    }

    private function checkAvailability()
    {
        $place = Place::lockForUpdate()->findOrFail($this->place_id);

        $this->checkPlaceStatus($place);
        $this->checkOverlap();
    }

    public function store()
    {
        $rules = $this->rules();
        $rules['start_at'] = ['required', 'date', 'after_or_equal:now'];

        $this->validate($rules);

        DB::transaction(function () {
            $this->checkAvailability();

            PlaceBlock::create([
                'place_id' => $this->place_id,
                'start_at' => $this->start_at,
                'end_at' => $this->end_at,
                'reason' => $this->reason,
            ]);
        });

        $this->reset();
    }

    public function update()
    {
        $this->validate();

        DB::transaction(function () {
            $this->checkAvailability();

            $this->placeBlock->update([
                'place_id' => $this->place_id,
                'start_at' => $this->start_at,
                'end_at' => $this->end_at,
                'reason' => $this->reason,
            ]);
        });
    }
}

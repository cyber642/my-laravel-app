<?php

namespace App\Livewire\Forms;

use App\Models\Booking;
use App\Models\PlaceBlock;
use Livewire\Attributes\Validate;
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

        $placeBlockId = $this->placeBlock?->id;

        return [
            'place_id' => ['required', 'integer', 'exists:places,id'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'reason' => ['required', 'string', 'max:255']
        ];

    }

    private function checkOverlap()
    {
        $bookings = Booking::where('place_id', $this->place_id)
            ->where('status', 'confirmed')
            ->where('starts_at', '<', $this->end_at)
            ->where('ends_at', '>', $this->start_at);

        if ($bookings->exists()) {
            $this->addError('place_id', 'Место уже заброноровано на выбранное время');

            return false;
        }

        $blocks = PlaceBlock::where('place_id', $this->place_id)
            ->where('start_at', '<', $this->end_at)
            ->where('end_at', '>', $this->start_at);

        if ($this->placeBlock){
            $blocks->where('id', '!=', $this->placeBlock->id);
        }

        if ($blocks->exists()) {
            $this->addError('place_id', 'На это время уже есть блокировка места.');

            return false;
        }

        return true;
    }

    public function store(){

        $rules = $this->rules();
        $rules['start_at'] = ['required', 'date', 'after_or_equal:now'];

        $this->validate($rules);

        if (!$this->checkOverlap()) {
            return false;
        }

        PlaceBlock::create([
            'place_id' => $this->place_id,
            'start_at' => $this->start_at,
            'end_at' => $this->end_at,
            'reason' => $this->reason
        ]);

        $this->reset();
        return true;

    }

    public function update(){

        $this->validate();

        if (!$this->checkOverlap()) {
            return false;
        }

        $this->placeBlock->update([
            'place_id' => $this->place_id,
            'start_at' => $this->start_at,
            'end_at' => $this->end_at,
            'reason' => $this->reason
        ]);

        return true;
    }


}

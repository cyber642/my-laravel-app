<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Place;

class PlaceForm extends Form
{
    public ?Place $place = null;
    public $number;
    public $zone = 'main';
    public $cpu;
    public $gpu;
    public $ram_gb;
    public $status = 'available';
    public $game_ids = [];
    public function rules()
    {
        $uniqueRule = 'unique:places,number';

        if ($this->place) {
            $uniqueRule = $uniqueRule . ',' . $this->place->id;
        }

        return [
            'number' => ['required', 'integer', 'min:1', $uniqueRule],
            'zone' => ['required', 'in:main,vip'],
            'cpu' => ['nullable', 'string', 'max:100'],
            'gpu' => ['nullable', 'string', 'max:100'],
            'ram_gb' => ['nullable', 'integer', 'min:1', 'max:32767'],
            'status' => ['required', 'in:available,occupied,maintenance'],
            'game_ids' => ['nullable', 'array'],
            'game_ids.*' => ['exists:games,id'],
        ];
    }

    public function store()
    {
        $this->validate();

        $place = Place::create([
            'number' => $this->number,
            'zone' => $this->zone,
            'cpu' => $this->cpu,
            'gpu' => $this->gpu,
            'ram_gb' => $this->ram_gb,
            'status' => $this->status,
        ]);

        $place->games()->sync($this->game_ids);

        $this->reset();
    }

    public function update()
    {
        $this->validate();

        $this->place->update([
            'number' => $this->number,
            'zone' => $this->zone,
            'cpu' => $this->cpu,
            'gpu' => $this->gpu,
            'ram_gb' => $this->ram_gb,
            'status' => $this->status,
        ]);

        $this->place->games()->sync($this->game_ids);
    }
}

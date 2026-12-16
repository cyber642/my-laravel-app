<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Tariff;
class TariffForm extends Form
{
    public ?Tariff $tariff = null;
    public $name;
    public $description;
    public $zone;
    public $price;
    public $is_night = false;

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'zone' => ['nullable', 'string', 'max:50'],
            'is_night' => ['boolean'],
            'price' => ['required', 'integer', 'min:0'],
        ];
    }

    public function store()
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $this->validate();

        Tariff::create([
            'name' => $this->name,
            'description' => $this->description,
            'zone' => $this->zone,
            'price' => $this->price,
            'is_night' => $this->is_night,
        ]);

        $this->reset();
    }

    public function update()
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $this->validate();

        $this->tariff->update([
            'name' => $this->name,
            'description' => $this->description,
            'zone' => $this->zone,
            'price' => $this->price,
            'is_night' => $this->is_night,
        ]);
    }
}

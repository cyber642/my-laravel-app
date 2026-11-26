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

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'zone' => ['nullable', 'string', 'max:50'],
            'price' => ['required', 'integer', 'min:0'],
        ];
    }

    public function store()
    {
        $this->validate();

        Tariff::create([
            'name' => $this->name,
            'description' => $this->description,
            'zone' => $this->zone,
            'price' => $this->price,
        ]);

        $this->reset();
    }

    public function update()
    {
        $this->validate();

        $this->tariff->update([
            'name' => $this->name,
            'description' => $this->description,
            'zone' => $this->zone,
            'price' => $this->price,
        ]);
    }
}

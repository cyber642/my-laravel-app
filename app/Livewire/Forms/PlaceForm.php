<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Place;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

    private function checkStatusChange(Place $place)
    {
        if ($this->status !== 'maintenance') {
            return;
        }

        if ($place->currentStatus() === 'occupied') {
            throw ValidationException::withMessages([
                'form.status' => 'Нельзя перевести занятое место на обслуживание.',
            ]);
        }

        $hasBookings = $place->bookings()
            ->where('status', 'confirmed')
            ->where('starts_at', '>', now())
            ->exists();

        if ($hasBookings) {
            throw ValidationException::withMessages([
                'form.status' => 'У места есть будущие бронирования. Сначала отмените или перенесите их.',
            ]);
        }
    }

    public function store()
    {
        $this->validate();

        DB::transaction(function () {

            $place = Place::create([
                'number' => $this->number,
                'zone' => $this->zone,
                'cpu' => $this->cpu,
                'gpu' => $this->gpu,
                'ram_gb' => $this->ram_gb,
                'status' => $this->status,
            ]);

            $place->games()->sync($this->game_ids);
        });

        $this->reset();
    }

    public function update()
    {
        $this->validate();

        DB::transaction(function () {

            $place = Place::lockForUpdate()->findOrFail($this->place->id);

            $this->checkStatusChange($place);

            $place->update([
                'number' => $this->number,
                'zone' => $this->zone,
                'cpu' => $this->cpu,
                'gpu' => $this->gpu,
                'ram_gb' => $this->ram_gb,
                'status' => $this->status,
            ]);

            $place->games()->sync($this->game_ids);
        });
    }

    public static function delete($id)
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        DB::transaction(function () use ($id) {
            $place = Place::lockForUpdate()->findOrFail($id);

            if ($place->bookings()->exists() || $place->blocks()->exists()) {
                throw ValidationException::withMessages(['delete' => 'У места есть бронирования или блокировки. Удаление недоступно.']);
            }

            $place->games()->detach();
            $place->delete();
        });
    }
}

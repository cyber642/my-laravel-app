<?php

namespace App\Livewire\Forms;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Game;

class GameForm extends Form
{
    public $name;
    public $genre;
    public $description;
    public ?Game $game = null;
    public $places = [];


    public function rules()
    {
        $gameId = $this->game?->id;
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('games', 'name')->ignore($gameId)],
            'genre' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'places' => ['nullable', 'array'],
            'places.*' => ['exists:places,id'],
        ];
    }

    public function store()
    {
        $this->validate();

        DB::transaction(function () {
            $game = Game::create([
                'name' => $this->name,
                'genre' => $this->genre,
                'description' => $this->description,
            ]);
            $game->places()->sync($this->places);
        });
        $this->reset();
    }

    public function update()
    {
        $this->validate();

        DB::transaction(function () {
            $this->game->update([
                'name' => $this->name,
                'genre' => $this->genre,
                'description' => $this->description,
            ]);
            $this->game->places()->sync($this->places);
        });

    }

    public static function delete($id)
    {
        abort_unless(auth()->user()->hasAnyRole(['admin', 'manager']), 403);

        DB::transaction(function () use ($id) {
            $game = Game::lockForUpdate()->findOrFail($id);
            $game->places()->detach();
            $game->delete();
        });
    }
}

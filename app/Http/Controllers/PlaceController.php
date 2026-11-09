<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Place;
use Illuminate\Validation\Rule;

class PlaceController
{
    public function index()
    {
        $places = Place::all();
        return view('place.index', compact('places'));
    }

    public function create()
    {
        $games = Game::all();
        return view('place.create', compact('games'));
    }

    public function store()
    {
        $data = request()->validate([
           'number' => ['required', 'integer', 'min:1', 'unique:places,number'],
           'zone' => ['required', 'in:main,vip'],
           'cpu' => ['nullable', 'string', 'max:100'],
           'gpu' => ['nullable', 'string', 'max:100'],
           'ram_gb' => ['nullable', 'integer', 'min:1', 'max:32767'],
           'status' => ['sometimes', 'in:available,occupied,maintenance'],
        ]);
        $place = Place::create($data);

        if (request('game_ids')) {
            $place->games()->attach(request('game_ids'));
        }

        return redirect()->route('place.index');
    }

    public function show(Place $place){
        return view('place.show', compact('place'));
    }

    public function edit(Place $place){
        $games = Game::all();
        return view('place.edit', compact('place', 'games'));
    }

    public function update(Place $place){
        $data = request()->validate([
            'number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('places', 'number')->ignore($place->id),
            ],
            'zone' => ['required', 'in:main,vip'],
            'cpu' => ['nullable', 'string', 'max:100'],
            'gpu' => ['nullable', 'string', 'max:100'],
            'ram_gb' => ['nullable', 'integer', 'min:1', 'max:32767'],
            'status' => ['required', 'in:available,occupied,maintenance'],
        ]);
        $place->update($data);

        // синхронизация игр при добавлении
        if (request('game_ids')) {
            $place->games()->sync(request('game_ids'));
        } else {
            $place->games()->detach();
        }

        return redirect()->route('place.show', $place->id);
    }

    public function destroy(Place $place){
        $place->delete();
        return redirect()->route('place.index');
    }

}

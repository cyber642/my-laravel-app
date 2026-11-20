<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Validation\Rule;

class GameController
{
    public function index()
    {
        $games = Game::all();

        return view('game.index', compact('games'));
    }

    public function show(Game $game)
    {
        return view('game.show', compact('game'));
    }

    public function create()
    {
        return view('game.create');
    }

    public function store()
    {
        $data = request()->validate([
            'name' => ['required', 'string', 'max:255', 'unique:games,name'],
            'genre' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Game::create($data);

        return redirect()->route('game.index');
    }

    public function edit(Game $game)
    {
        return view('game.edit', compact('game'));
    }

    public function update(Game $game)
    {
        $data = request()->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('games', 'name')->ignore($game->id),
            ],
            'genre' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $game->update($data);
        return redirect()->route('game.show', $game->id);
    }

    public function destroy(Game $game)
    {
        $game->places()->detach();
        $game->delete();

        return redirect()->route('game.index');
    }
}

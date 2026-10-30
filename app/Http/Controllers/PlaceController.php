<?php

namespace App\Http\Controllers;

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
        return view('place.create');
    }

    public function store()
    {
        $data = request()->validate([
           'number' => ['required', 'integer', 'min:1', 'unique:places,number'],
           'zone' => ['required', 'in:main,vip'],
           'cpu' => ['nullable', 'string', 'max:100'],
           'gpu' => ['nullable', 'string', 'max:100'],
           'ram_gb' => ['nullable', 'integer', 'min:1', 'max:32767'],
           'price_per_hour' => ['required', 'integer', 'min:0'],
           'status' => ['sometimes', 'in:available,occupied,maintenance'],
        ]);
        Place::create($data);
        return redirect()->route('place.index');
    }

    public function show(Place $place){
        return view('place.show', compact('place'));
    }

    public function edit(Place $place){
        return view('place.edit', compact('place'));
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
            'price_per_hour' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:available,occupied,maintenance'],
        ]);
        $place->update($data);
        return redirect()->route('place.show', $place->id);
    }

    public function destroy(Place $place){
        $place->delete();
        return redirect()->route('place.index');
    }

}

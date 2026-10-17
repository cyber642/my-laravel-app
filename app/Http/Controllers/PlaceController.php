<?php

namespace App\Http\Controllers;

use App\Models\Place;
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
        $data=request()->validate([
           'number'=>'integer',
           'zone'=>'string',
           'cpu'=>'string',
           'gpu'=>'string',
           'ram_gb'=>'integer',
           'price_per_hour'=>'integer',
           'status'=>'string',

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
        $data=request()->validate([
            'number'=>'integer',
            'zone'=>'string',
            'cpu'=>'string',
            'gpu'=>'string',
            'ram_gb'=>'integer',
            'price_per_hour'=>'integer',
            'status'=>'string',

        ]);
        $palce->update($data);
        return redirect()->route('place.show', $place->id);
    }

    public function destroy(Place $place){
        $place->delete();
        return redirect()->route('place.index');
    }

}

<?php

namespace App\Http\Controllers;

use App\Models\Tariff;

class \TariffController
{
    public function index()
    {
        $tariffs = Tariff::all();
        return view('tariff.index', compact('tariffs'));
    }

    public function create()
    {
        return view('tariff.create');
    }

    public function store()
    {
        $data = request()->validate([
            'name' => 'string',
            'description' => 'string',
            'zone' => 'string',
            'price' => 'integer',
        ]);
        Tariff::create($data);
        return redirect()->route('tariff.index');
    }

    public function show(Tariff $tariff)
    {
        return view('tariff.show', compact('tariff'));
    }

    public function edit(Tariff $tariff)
    {
        return view('tariff.edit', compact('tariff'));
    }

    public function update(Tariff $tariff)
    {
        $data = request()->validate([
            'name' => 'string',
            'description' => 'string',
            'zone' => 'string',
            'price' => 'integer',
        ]);
        $tariff->update($data);
        return redirect()->route('tariff.show', $tariff->id);
    }

    public function destroy(Tariff $tariff)
    {
        $tariff->delete();
        return redirect()->route('tariff.index');
    }
}

<?php

namespace App\Http\Controllers;
use App\Models\User;
class UserController
{
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }

    public function show(User $user){
        return view('user.show', compact('user'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store()
    {
        $data = request()->validate([
            'name' => 'string',
            'email' => 'string',
            'password' => 'string',
            'phone' => 'string',
        ]);

        User::create($data);
        return redirect()->route('user.index');
    }

    public function edit(User $user){
        return view('user.edit', compact('user'));
    }

    public function update(User $user){
        $data = request()->validate([
            'name' => 'string',
            'email' => 'string',
            'password' => 'string',
            'phone' => 'string',

        ]);

        $user->update($data);
        return redirect()->route('user.show', $user->id);
    }

    public function destroy(User $user){
        $user->delete();
        return redirect()->route('user.index');
    }


}

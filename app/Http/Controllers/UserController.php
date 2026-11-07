<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Validation\Rule;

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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[\+\d\s\-\(\)]+$/u', 'unique:users,phone'],
        ]);

        User::create($data);
        return redirect()->route('user.index');
    }

    public function edit(User $user){
        return view('user.edit', compact('user'));
    }

    public function update(User $user){
        $data = request()->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[\+\d\s\-\(\)]+$/u',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
        ]);

        $user->update($data);
        return redirect()->route('user.show', $user->id);
    }

    public function destroy(User $user){
        $user->delete();
        return redirect()->route('user.index');
    }



}

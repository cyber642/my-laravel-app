<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Form;
use App\Models\Wallet;
use Illuminate\Validation\ValidationException;

class UserForm extends Form
{
    public $name;
    public $email;
    public $password;
    public $phone;
    public ?User $user = null;

    public function rules()
    {
        $userId = $this->user?->id;

        return [
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Zа-яА-ЯёЁ\s\-]+$/u'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[\+\d\s\-\(\)]+$/u',
                Rule::unique('users', 'phone')->ignore($userId),
            ],
        ];
    }

    public function store()
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $this->validate();

        DB::transaction(fn () => User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'phone' => $this->phone,
        ]));

        $this->reset();
    }

    public function update()
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $this->validate();

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'phone' => $this->phone,
        ]);
    }

    public static function delete($id)
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        DB::transaction(function () use ($id) {
            $user = User::lockForUpdate()->findOrFail($id);

            if ($user->is(auth()->user())) {
                throw ValidationException::withMessages(['delete' => 'Нельзя удалить свой аккаунт.']);
            }

            if ($user->transactions()->exists() || Wallet::where('user_id', $user->id)->exists()) {
                throw ValidationException::withMessages(['delete' => 'Нельзя удалить пользователя с историей платежей.']);
            }

            if ($user->bookings()->exists()) {
                throw ValidationException::withMessages(['delete' => 'У пользователя есть бронирования. Удаление недоступно.']);
            }

            $user->wallet->delete();
            $user->delete();
        });
    }
}

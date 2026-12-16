<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Form;

class AdminWalletForm extends Form
{
    public $userId;
    public $amount;
    public $operation = 'deposit';

    #[Locked]
    public string $operationKey;

    public function startOperation()
    {
        $this->operationKey = (string) Str::uuid();
    }

    public function rules()
    {
        return [
            'userId' => ['required', 'integer', 'exists:users,id'],
            'operation' => ['required', 'in:deposit,withdraw'],
            'amount' => ['required', 'regex:/^\d{1,7}(\.\d{1,2})?$/', 'numeric', 'min:0.01'],
        ];
    }

    public function messages()
    {
        return [
            'userId.*' => 'Выберите пользователя.',
            'operation.*' => 'Выберите пополнение или списание.',
            'amount.*' => 'Укажите положительную сумму до 9 999 999,99 ₽ с точностью до копеек.',
        ];
    }

    private function checkBalance(User $user)
    {
        if (!$user->canWithdrawFloat($this->amount)) {
            throw ValidationException::withMessages([
                'form.amount' => 'В кошельке недостаточно средств.',
            ]);
        }
    }

    public function store()
    {
        $this->validate();

        DB::transaction(function () {
            $user = User::lockForUpdate()->findOrFail($this->userId);

            // Повторный запрос с тем же ключом не меняет баланс второй раз.
            if ($user->transactions()->where('meta->operation_key', $this->operationKey)->exists()) {
                return;
            }

            $meta = [
                'admin_id' => auth()->id(),
                'operation_key' => $this->operationKey,
                'description' => 'Операция администратора',
            ];

            if ($this->operation === 'deposit') {
                $user->depositFloat($this->amount, $meta);
                return;
            }

            $this->checkBalance($user);
            $user->withdrawFloat($this->amount, $meta);
        });

        $this->reset('amount');
        $this->startOperation();
    }
}

<?php

namespace App\Livewire\Forms;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Lottery;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Illuminate\Validation\ValidationException;
use Livewire\Form;

class WalletForm extends Form
{
    public $amount;
    #[Locked] public ?string $paymentKey = null;
    private Wallet $payment;

    public function rules()
    {
        return [
            'amount' => ['required', 'numeric', 'min:50.00', 'max:1000000.00', 'decimal:0,2'],
        ];
    }

    public function messages()
    {
        return [
            'amount.*' => 'Введите сумму от 50 до 1 000 000,00 ₽',
        ];
    }

    public function startPayment()
    {
        $this->paymentKey = (string) Str::uuid();
    }

    public function store()
    {
        $this->validate();

        DB::transaction(function () {
            $user = User::lockForUpdate()->findOrFail(auth()->id());

            $this->payment = Wallet::firstOrCreate([
                'user_id' => $user->id,
                'payment_key' => $this->paymentKey,
            ], ['amount' => $this->amount]);

            if ($this->payment->wasRecentlyCreated) {
                $this->processPayment($user);
            }
        });

        $this->checkPaymentStatus();
        auth()->user()->unsetRelation('wallet');
        $this->reset();
    }

    private function processPayment(User $user)
    {
        $this->payment->status = $this->simulatePayment();

        if ($this->payment->status === 'paid') {
            $user->depositFloat($this->payment->amount, [
                'payment_key' => $this->paymentKey,
                'description' => 'Пополнение кошелька №'.$this->payment->id,
            ]);
        }

        $this->payment->save();
    }

    private function checkPaymentStatus()
    {
        if ($this->payment->status !== 'paid') {
            $this->startPayment();

            throw ValidationException::withMessages([
                'form.amount' => $this->payment->status === 'insufficient_funds'
                    ? 'На карте недостаточно средств.'
                    : 'Ошибка перевода. Попробуйте ещё раз.',
            ]);
        }
    }

    private function simulatePayment()
    {
        if (Lottery::odds(1, 2)->choose()) {
            return 'paid';
        }

        return Lottery::odds(1, 2)->choose() ? 'insufficient_funds' : 'transfer_failed';
    }
}

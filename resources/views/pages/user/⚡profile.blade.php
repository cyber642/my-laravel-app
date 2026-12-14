<?php

use App\Models\User;
use Livewire\Component;

new class extends Component {
    public User $user;

    public function mount()
    {
        $this->user = auth()->user();
    }
};
?>

<div>
    Баланс пользователя: {{$user->balance}};
    @foreach($user->transactions as $transaction)
        <ul>
            <li>
                {{ $transaction->amountFloat }}
                {{ $transaction->type }}
                {{ $transaction->created_at }}
            </li>
        </ul>

    @endforeach
</div>

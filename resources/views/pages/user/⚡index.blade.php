<?php

use App\Models\User;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public $users = [];

    public function mount()
    {
        $this->users = User::all();
    }


};
?>

<div>
    <div class="mt-3 ml-3">
        @foreach($users as $user)
            <div>
                <a href="{{route('user.show', $user->id)}}">{{$user->name}}_{{$user->role}} - {{$user->balance}}₽</a>
            </div>
        @endforeach
        <a href="{{ route('user.create') }}" class="inline-flex items-center px-2 py-1 border rounded mt-2">
            Создать пользователя
        </a>


    </div>
</div>

<?php
use App\Models\User;
use Livewire\Component;

new class extends Component
{
    public User $user;

    public function delete(){
        $this->user->delete();
        return redirect()->route('user.index');
    }
};
?>

<div>
    <div class="mt-3 ml-3">
        ID: {{$user->id}}<br>
        Имя: {{$user->name}}<br>
        Почта: {{$user->email}}<br>
        Телефон: {{$user->phone}} <br>
        Баланс: {{$user->balance}}₽
    </div>
    <div class="flex gap-1 mt-3">
        <a href="{{route('user.index')}}" class="inline-flex px-2 py-1 border rounded mt-3 ml-3">Назад</a>
        <a href="{{route('user.edit', $user->id)}}" class="inline-flex px-2 py-1 border rounded mt-3 ml-3">Изменить</a>
        <button wire:click="delete" wire:confirm="Вы уверены?" class="inline-flex px-2 py-1 border rounded mt-3 ml-3 cursor-pointer">Удалить</button>
    </div>
</div>

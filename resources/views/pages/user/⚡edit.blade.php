<?php

use App\Livewire\Forms\UserForm;
use App\Models\User;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public User $user;
    public UserForm $form;

    public function mount()
    {
        $this->form->user = $this->user;
        $this->form->name = $this->user->name;
        $this->form->email = $this->user->email;
        $this->form->phone = $this->user->phone;
    }

    public function update()
    {
        $this->form->update();
        return redirect()->route('user.show', $this->user->id);
    }
};
?>

<div>
    <form wire:submit="update">
        <div class="mx-auto font-bold text-4xl text-center"><h1>Изменение данных пользователя</h1></div>
        <div class="border rounded p-6 max-w-md mx-auto mt-4">
            <div class="mb-4">
                <label for="name" class="block">Имя</label>
                <input type="text" wire:model="form.name"
                       class="border rounded w-full px-3 py-2" id="name"
                       placeholder="Введите ваше имя">
                @error('form.name')
                <div class="text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="email" class="block">Почта</label>
                <input type="email" wire:model="form.email"
                       class="border rounded w-full px-3 py-2" id="email"
                       placeholder="Email">
                @error('form.email')
                <div class="text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="password" class="block">Пароль</label>
                <input type="password" wire:model="form.password"
                       class="border rounded w-full px-3 py-2" id="password"
                       placeholder="Password">
                @error('form.password')
                <div class="text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="phone" class="block">Телефон</label>
                <input type="tel" wire:model="form.phone"
                       class="border rounded w-full px-3 py-2" id="phone"
                       placeholder="Телефон">
                @error('form.phone')
                <div class="text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="flex justify-center gap-1 mt-3">
            <button type="submit"
                    class="inline-flex items-center px-2 py-1 border rounded mt-3 ml-3 cursor-pointer">
                Сохранить
            </button>
            <a href="{{route('user.index')}}"
               class="inline-flex items-center px-2 py-1 border rounded mt-3 ml-3">Назад</a>
        </div>
    </form>
</div>

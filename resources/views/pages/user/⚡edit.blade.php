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

<x-admin.form title="Редактирование пользователя" section="Пользователи"
              :back="route('user.index')" action="update">
    <x-admin.field name="name" label="Имя" />
    <x-admin.field name="email" label="Почта" type="email" />
    <x-admin.field name="phone" label="Телефон" type="tel" />
    <x-admin.field name="password" label="Пароль" type="password" autocomplete="new-password" />
</x-admin.form>

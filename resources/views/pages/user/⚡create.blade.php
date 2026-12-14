<?php

use App\Livewire\Forms\UserForm;
use App\Models\User;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public UserForm $form;

    public function save()
    {
        $this->form->store();
        return redirect()->route('user.index');
    }
};
?>

<x-admin.form title="Создание пользователя" section="Пользователи"
              :back="route('user.index')" action="save">
    <x-admin.field name="name" label="Имя" />
    <x-admin.field name="email" label="Почта" type="email" />
    <x-admin.field name="phone" label="Телефон" type="tel" />
    <x-admin.field name="password" label="Пароль" type="password" autocomplete="new-password" />
</x-admin.form>

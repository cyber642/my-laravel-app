<?php

use App\Livewire\Forms\TariffForm;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public TariffForm $form;

    public function save()
    {
        $this->form->store();
        return redirect()->route('tariff.index');
    }
};
?>

<x-admin.form title="Создание тарифа" section="Тарифы"
              :back="route('tariff.index')" action="save">
    <x-admin.field name="name" label="Название тарифа" />
    <x-admin.field name="price" label="Цена (₽)" type="number" step="0.01" />
    <x-admin.field name="zone" label="Зал" type="select" :wide="true">
        <option value="">Все залы</option>
        <option value="main">Основной зал</option>
        <option value="vip">VIP-зал</option>
    </x-admin.field>
    <x-admin.field name="description" label="Описание" type="textarea" :wide="true" />
</x-admin.form>

<?php

use App\Livewire\Forms\TariffForm;
use App\Models\Tariff;
use Livewire\Component;

new class extends Component {
    public Tariff $tariff;
    public TariffForm $form;

    public function mount()
    {
        $this->form->name = $this->tariff->name;
        $this->form->description = $this->tariff->description;
        $this->form->zone = $this->tariff->zone;
        $this->form->is_night = $this->tariff->is_night;
        $this->form->price = $this->tariff->price;
        $this->form->tariff = $this->tariff;
    }

    public function update()
    {
        $this->form->update();
        return redirect()->route('tariff.show', $this->tariff->id);
    }
};
?>

<x-admin.form title="Редактирование тарифа" section="Тарифы"
              :back="route('tariff.index')" action="update">
    <x-admin.field name="name" label="Название тарифа" />
    <x-admin.field name="price" label="Цена за час (₽)" type="number" min="0" step="1" />
    <label class="flex items-center gap-2 text-sm sm:col-span-2">
        <input type="checkbox" wire:model="form.is_night" class="rounded border-slate-300 text-teal-700">
        Только ночью · 21:00–06:00
    </label>
    <x-admin.field name="zone" label="Зал" type="select" :wide="true">
        <option value="">Все залы</option>
        <option value="main">Основной зал</option>
        <option value="vip">VIP-зал</option>
    </x-admin.field>
    <x-admin.field name="description" label="Описание" type="textarea" :wide="true" />
</x-admin.form>

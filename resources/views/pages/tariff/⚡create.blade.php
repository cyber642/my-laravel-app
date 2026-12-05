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

<div>
    <div class="mx-auto font-bold text-4xl text-center"><h1>Создание тарифа</h1></div>
    <div class="border rounded p-6 max-w-md mx-auto mt-4">
        <form wire:submit="save">
            <div class="mb-4">
                <label for="name" class="block">Название тарифа</label>
                <input type="text" wire:model="form.name" class="form-control @error('form.name') is-invalid @enderror" id="name"
                       placeholder="Название">
                @error('form.name')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="description" class="block">Описание</label>
                <textarea wire:model="form.description" class="form-control @error('form.description') is-invalid @enderror"
                          id="description" placeholder="Описание"></textarea>
                @error('form.description')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="zone" class="block">Зона</label>
                <select wire:model="form.zone" class="form-select @error('form.zone') is-invalid @enderror" id="zone">
                    <option value="">Все зоны</option>
                    <option value="main">Main</option>
                    <option value="vip">Vip</option>
                </select>
                @error('form.zone')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="price" class="block">Цена</label>
                <input type="number" wire:model="form.price" class="form-control @error('form.price') is-invalid @enderror" id="price"
                       placeholder="Цена">
                @error('form.price')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-dark mt-3">Создать</button>
            <a href="{{ route('tariff.index') }}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
</div>
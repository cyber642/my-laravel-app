<?php

use App\Livewire\Forms\TariffForm;
use App\Models\Tariff;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public Tariff $tariff;
    public TariffForm $form;

    public function mount()
    {
        $this->form->name = $this->tariff->name;
        $this->form->description = $this->tariff->description;
        $this->form->zone = $this->tariff->zone;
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

<div>
    <div class="mx-auto font-bold text-4xl text-center"><h1>Изменение тарифа</h1></div>
    <div class="border rounded p-6 max-w-md mx-auto mt-4">
        <form wire:submit="update">
            <div class="mb-4">
                <label for="name" class="block">Название тарифа</label>
                <input type="text" wire:model="form.name" class="form-control @error('form.name') is-invalid @enderror" id="name"
                       value="{{ old('name', $tariff->name) }}">
                @error('form.name')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="description" class="block">Описание</label>
                <textarea wire:model="form.description" class="form-control @error('form.description') is-invalid @enderror"
                          id="description">{{ old('description', $tariff->description) }}</textarea>
                @error('form.description')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="zone" class="block">Зона</label>
                <select wire:model="form.zone" class="form-select @error('form.zone') is-invalid @enderror" id="zone">
                    <option value="" {{ $tariff->zone == '' || $tariff->zone === null ? 'selected' : '' }}>Все зоны</option>
                    <option value="main" {{ $tariff->zone == 'main' ? 'selected' : '' }}>Main</option>
                    <option value="vip" {{ $tariff->zone == 'vip' ? 'selected' : '' }}>Vip</option>
                </select>
                @error('form.zone')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="price" class="block">Цена</label>
                <input type="number" wire:model="form.price" class="form-control @error('form.price') is-invalid @enderror" id="price"
                       value="{{ old('price', $tariff->price) }}">
                @error('form.price')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-dark mt-3">Изменить</button>
            <a href="{{ route('tariff.index') }}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
</div>
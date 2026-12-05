<?php

use App\Models\Tariff;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public Tariff $tariff;

    public function delete()
    {
        $this->tariff->delete();
        return redirect()->route('tariff.index');
    }
};
?>

<div class="mt-3 ml-3">
    <div>
        <div>{{ $tariff->name }}</div>
        <div>{{ $tariff->description }}</div>
        <div>Зона: {{ $tariff->zone ?: 'Все зоны' }}</div>
        <div>Цена: {{ $tariff->price }}</div>
    </div>
    <div>
        <a href="{{ route('tariff.index') }}" class="btn btn-dark">Назад</a>
        <a href="{{ route('tariff.edit', $tariff->id) }}" class="btn btn-dark">Изменить</a>
        <button wire:click="delete" wire:confirm="Вы уверены?" class="inline-flex px-2 py-1 border rounded mt-3 ml-3 cursor-pointer">Удалить</button>
    </div>
</div>
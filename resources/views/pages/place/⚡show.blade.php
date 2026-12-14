<?php

use App\Models\Place;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public Place $place;

    public function delete()
    {
        $this->place->delete();
        return redirect()->route('place.index');
    }
};
?>

<div class="mt-3 ml-3">
    <div>
        <div>{{ $place->number }}. {{ $place->zone }}</div>
        <div>{{ $place->cpu }}/{{ $place->gpu }}/{{ $place->ram_gb }}</div>
        <div>
            Статус:
            {{ [
                'available' => 'Доступно',
                'occupied' => 'Занято',
                'maintenance' => 'На обслуживании',
            ][$place->currentStatus()] }}
        </div>
        <div>
            Игры:
            @forelse($place->games as $game)
                <span class="badge bg-secondary">{{ $game->name }}</span>
            @empty
                <span class="badge text-bg-danger">Нет игр</span>
            @endforelse
        </div>
    </div>
    <div>
        <a href="{{ route('place.index') }}" class="btn btn-dark">Назад</a>
        <a href="{{ route('place.edit', $place->id) }}" class="btn btn-dark">
            Изменить
        </a>
        <button wire:click="delete" wire:confirm="Вы уверены?"
                class="inline-flex px-2 py-1 border rounded mt-3 ml-3 cursor-pointer">
            Удалить
        </button>
    </div>
</div>

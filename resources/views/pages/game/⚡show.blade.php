<?php

use App\Models\Game;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public Game $game;

    public function delete()
    {
        $this->game->delete();
        return redirect()->route('game.index');
    }
};
?>

<div class="mt-3 ml-3">
    <div>
        <div>{{ $game->name }}. {{ $game->genre }}</div>
        <div>{{ $game->description }}</div>
        @if($game->places->count())
        <div>
            <strong>Места проведения:</strong>
            <ul>
                @foreach($game->places as $place)
                    <li>Место №{{ $place->number }} ({{ $place->zone }})</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
    <div>
        <a href="{{ route('game.index') }}" class="btn btn-dark">Назад</a>
        <a href="{{ route('game.edit', $game->id) }}" class="btn btn-dark">Изменить</a>
        <button wire:click="delete" wire:confirm="Вы уверены?" class="inline-flex px-2 py-1 border rounded mt-3 ml-3 cursor-pointer">Удалить</button>
    </div>
</div>

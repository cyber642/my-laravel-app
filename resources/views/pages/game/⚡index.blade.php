<?php

use App\Models\Game;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public $games = [];

    public function mount()
    {
        $this->games = Game::all();
    }
};
?>

<div>
    <div class="mt-3 ml-3">
        <div><a href="{{ route('game.create') }}" class="btn btn-dark">Создать игру</a></div>
        @foreach($games as $game)
            <div><a href="{{ route('game.show', $game->id) }}">{{ $game->name }}. {{ $game->genre }}</a></div>
        @endforeach
    </div>
</div>

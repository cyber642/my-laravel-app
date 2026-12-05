<?php

use App\Livewire\Forms\GameForm;
use App\Models\Game;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {

    public Game $game;
    public GameForm $form;

    public function mount()
    {
        $this->form->name = $this->game->name;
        $this->form->genre = $this->game->genre;
        $this->form->description = $this->game->description;
        $this->form->places = $this->game->places->pluck('id')->toArray();
        $this->form->game = $this->game;
    }
    public function update()
    {
        $this->form->update();
        return redirect()->route('game.show', $this->game->id);
    }
};
?>

<div>

    <div class="mx-auto font-bold text-4xl text-center"><h1>Изменение данных игры</h1></div>
    <div class="border rounded p-6 max-w-md mx-auto mt-4">
        <form wire:submit="update">
            <div class="mb-4">
                <label for="name" class="block">Название</label>
                <input type="text" wire:model="form.name" class="form-control @error('form.name') is-invalid @enderror" id="name"
                       value="{{ old('name', $game->name) }}">
                @error('form.name')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="genre" class="block">Жанр</label>
                <input type="text" wire:model="form.genre" class="form-control @error('form.genre') is-invalid @enderror" id="genre"
                       value="{{ old('genre', $game->genre) }}">
                @error('form.genre')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="description" class="block">Описание</label>
                <textarea wire:model="form.description" class="form-control @error('form.description') is-invalid @enderror"
                          id="description" rows="4">{{ old('description', $game->description) }}</textarea>
                @error('form.description')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="block">Места проведения</label>
                @foreach(\App\Models\Place::all() as $place)
                    <div class="form-check">
                        <input type="checkbox" wire:model="form.places" value="{{ $place->id }}" class="form-check-input" id="place_{{ $place->id }}"
                            {{ in_array($place->id, $form->places ?? []) ? 'checked' : '' }}>
                        <label class="form-check-label" for="place_{{ $place->id }}">Место №{{ $place->number }} ({{ $place->zone }})</label>
                    </div>
                @endforeach
                @error('form.places')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-dark mt-3">Изменить</button>
            <a href="{{ route('game.index') }}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
</div>

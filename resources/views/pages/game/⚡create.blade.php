<?php

use App\Livewire\Forms\GameForm;
use App\Models\Place;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public GameForm $form;

    public function save()
    {
        $this->form->store();
        return redirect()->route('game.index');
    }
};
?>

<div>
    <div class="mx-auto font-bold text-4xl text-center"><h1>Создание игры</h1></div>
    <div class="border rounded p-6 max-w-md mx-auto mt-4">
        <form wire:submit="save">
            <div class="mb-4">
                <label for="name" class="block">Название</label>
                <input type="text" wire:model="form.name" class="form-control @error('form.name') is-invalid @enderror" id="name"
                       placeholder="Название игры">
                @error('form.name')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="genre" class="block">Жанр</label>
                <input type="text" wire:model="form.genre" class="form-control @error('form.genre') is-invalid @enderror"
                       id="genre"
                       placeholder="Жанр">
                @error('form.genre')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="description" class="block">Описание</label>
                <textarea wire:model="form.description" class="form-control @error('form.description') is-invalid @enderror"
                          id="description" rows="4" placeholder="Описание"></textarea>
                @error('form.description')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="block">Места проведения</label>
                @foreach(Place::all() as $place)
                    <div class="form-check">
                        <input type="checkbox" wire:model="form.places" value="{{ $place->id }}" class="form-check-input" id="place_{{ $place->id }}">
                        <label class="form-check-label" for="place_{{ $place->id }}">Место №{{ $place->number }} ({{ $place->zone }})</label>
                    </div>
                @endforeach
                @error('form.places')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-dark mt-3">Создать</button>
            <a href="{{ route('game.index') }}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
</div>
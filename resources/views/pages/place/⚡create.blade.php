<?php

use App\Livewire\Forms\PlaceForm;
use App\Models\Game;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public PlaceForm $form;
    public $games = [];

    public function mount()
    {
        $this->games = Game::all();
    }

    public function save()
    {
        $this->form->store();
        return redirect()->route('place.index');
    }
};
?>

<div>
    <div class="mx-auto font-bold text-4xl text-center">
        <h1>Создание места</h1>
    </div>

    <div class="border rounded p-6 max-w-md mx-auto mt-4">
        <form wire:submit="save">
            <div class="mb-4">
                <label for="number" class="block">Номер места</label>
                <input type="number" wire:model="form.number"
                       class="form-control @error('form.number') is-invalid @enderror"
                       id="number" min="1" placeholder="Номер места">
                @error('form.number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="zone" class="block">Зона</label>
                <select wire:model="form.zone"
                        class="form-select @error('form.zone') is-invalid @enderror"
                        id="zone">
                    <option value="main">Основная</option>
                    <option value="vip">VIP</option>
                </select>
                @error('form.zone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="cpu" class="block">Модель процессора</label>
                <input type="text" wire:model="form.cpu"
                       class="form-control @error('form.cpu') is-invalid @enderror"
                       id="cpu" placeholder="CPU">
                @error('form.cpu')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="gpu" class="block">Модель видеокарты</label>
                <input type="text" wire:model="form.gpu"
                       class="form-control @error('form.gpu') is-invalid @enderror"
                       id="gpu" placeholder="GPU">
                @error('form.gpu')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="ram_gb" class="block">Количество ОЗУ</label>
                <input type="number" wire:model="form.ram_gb"
                       class="form-control @error('form.ram_gb') is-invalid @enderror"
                       id="ram_gb" min="1" placeholder="ОЗУ">
                @error('form.ram_gb')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block">Игры на этом месте</label>
                @foreach($games as $game)
                    <div class="form-check">
                        <input type="checkbox" wire:model="form.game_ids"
                               value="{{ $game->id }}"
                               class="form-check-input @error('form.game_ids') is-invalid @enderror"
                               id="game_{{ $game->id }}">
                        <label class="form-check-label"
                               for="game_{{ $game->id }}">{{ $game->name }}</label>
                    </div>
                @endforeach
                @error('form.game_ids')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-dark mt-3">Создать</button>
            <a href="{{ route('place.index') }}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
</div>
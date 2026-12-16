<?php

use App\Livewire\Forms\GameForm;
use App\Models\Game;
use App\Models\Place;
use Livewire\Component;

new class extends Component {

    public Game $game;
    public GameForm $form;
    public array $places = [];

    public function mount()
    {
        $this->places = Place::orderBy('number')->get(['id', 'number', 'zone'])->toArray();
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

<x-admin.form title="Редактирование игры" section="Игры"
              :back="route('game.index')" action="update">
    <x-admin.field name="name" label="Название игры" />
    <x-admin.field name="genre" label="Жанр" />
    <x-admin.field name="description" label="Описание" type="textarea" :wide="true" />
    <fieldset class="sm:col-span-2">
        <legend class="mb-3 text-sm font-medium">Компьютеры с этой игрой</legend>
        <div class="grid max-h-64 gap-2 overflow-y-auto sm:grid-cols-2">
            @forelse($places as $place)
                <label class="flex cursor-pointer items-center gap-3 rounded-lg bg-slate-50 p-3 text-sm hover:bg-teal-50">
                    <input type="checkbox" class="rounded border-slate-300 text-teal-700 focus:ring-teal-600"
                           wire:model="form.places" value="{{ $place['id'] }}">
                    ПК №{{ $place['number'] }} · {{ $place['zone'] === 'vip' ? 'VIP' : 'Основной зал' }}
                </label>
            @empty
                <p class="text-sm text-slate-500">Список пуст.</p>
            @endforelse
        </div>
        @error('form.places')
            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
        @enderror
    </fieldset>
</x-admin.form>

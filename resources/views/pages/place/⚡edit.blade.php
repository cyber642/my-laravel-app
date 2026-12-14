<?php

use App\Livewire\Forms\PlaceForm;
use App\Models\Game;
use App\Models\Place;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public Place $place;
    public PlaceForm $form;
    public $games = [];

    public function mount()
    {
        $this->games = Game::all();

        $this->form->number = $this->place->number;
        $this->form->zone = $this->place->zone;
        $this->form->cpu = $this->place->cpu;
        $this->form->gpu = $this->place->gpu;
        $this->form->ram_gb = $this->place->ram_gb;
        $this->form->status = $this->place->status;
        $this->form->game_ids = $this->place->games->pluck('id')->toArray();
        $this->form->place = $this->place;
    }

    public function update()
    {
        $this->form->update();
        return redirect()->route('place.show', $this->place->id);
    }
};
?>

<x-admin.form title="Редактирование места" section="Места"
              :back="route('place.index')" action="update">
    <x-admin.field name="number" label="Номер места" type="number" min="1" />
    <x-admin.field name="zone" label="Зал" type="select">
        <option value="main">Основной зал</option>
        <option value="vip">VIP-зал</option>
    </x-admin.field>
    <x-admin.field name="cpu" label="Процессор" />
    <x-admin.field name="gpu" label="Видеокарта" />
    <x-admin.field name="ram_gb" label="Оперативная память (ГБ)" type="number" min="1" />
    <x-admin.field name="status" label="Статус" type="select">
        <option value="available">Доступно</option>
        <option value="occupied">Занято</option>
        <option value="maintenance">На обслуживании</option>
    </x-admin.field>
    <fieldset class="sm:col-span-2">
        <legend class="mb-3 text-sm font-medium">Игры на компьютере</legend>
        <div class="grid max-h-64 gap-2 overflow-y-auto sm:grid-cols-2">
            @forelse($games as $game)
                <label class="flex cursor-pointer items-center gap-3 rounded-lg bg-slate-50 p-3 text-sm hover:bg-teal-50">
                    <input type="checkbox" class="rounded border-slate-300 text-teal-700 focus:ring-teal-600"
                           wire:model="form.game_ids" value="{{ $game->id }}">
                    {{ $game->name }}
                </label>
            @empty
                <p class="text-sm text-slate-500">Список пуст.</p>
            @endforelse
        </div>
        @error('form.game_ids')
            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
        @enderror
    </fieldset>
</x-admin.form>

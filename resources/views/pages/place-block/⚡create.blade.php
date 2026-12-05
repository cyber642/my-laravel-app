<?php

use App\Livewire\Forms\PlaceBlockForm;
use App\Models\Place;
use App\Models\PlaceBlock;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public PlaceBlockForm $form;

    public $places = [];

    public function save()
    {
        if (!$this->form->store()) {
            return;
        }
        return redirect()->route('placeBlock.index');
    }

    public function mount()
    {
        $this->places = Place::all();
    }

};
?>

<div>
    <form wire:submit="save">
        <div class="mx-auto font-bold text-4xl text-center"><h1>Создание блокировки</h1></div>

        <div class="border rounded p-6 max-w-md mx-auto mt-4">
            <div class="mb-4">
                <label for="place_id" class="block">Место</label>
                <select id="place_id" wire:model="form.place_id"
                        class="border rounded w-full px-3 py-2">
                    <option value="">Выберите место</option>
                    @foreach($places as $place)
                        <option value="{{$place->id}}">
                            Место №{{$place->number}}
                        </option>
                    @endforeach
                </select>
                @error('form.place_id')
                    <div class="text-red-400 text-sm mt-1">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="start_at" class="block">Начало блокировки</label>

                <input type="datetime-local" id="start_at" wire:model="form.start_at"
                       class="border rounded w-full px-3 py-2">
                @error('form.start_at')
                <div class="text-red-400 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="end_at" class="block">Конец блокировки</label>

                <input type="datetime-local" id="end_at" wire:model="form.end_at"
                       class="border rounded w-full px-3 py-2">
                @error('form.end_at')
                <div class="text-red-400 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="reason" class="block">Причина блокировки</label>
                <input type="tel" wire:model="form.reason"
                       class="border rounded w-full px-3 py-2" id="reason"
                       placeholder="Причина блокировки">
                @error('form.reason')
                <div class="text-red-400 text-sm mt-1">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="flex justify-center gap-1 mt-3">
            <button type="submit"
                    class="inline-flex items-center px-2 py-1 border rounded mt-3 ml-3 cursor-pointer">Создать
            </button>
            <a href="{{route('placeBlock.index')}}"
               class="inline-flex items-center px-2 py-1 border rounded mt-3 ml-3">Назад</a>
        </div>
    </form>
</div>

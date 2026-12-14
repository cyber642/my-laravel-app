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
        $this->form->store();
        return redirect()->route('placeBlock.index');
    }

    public function mount()
    {
        $this->places = Place::orderBy('number')->get();
    }

};
?>

<x-admin.form title="Создание блокировки" section="Блокировки"
              :back="route('placeBlock.index')" action="save">
    <x-admin.field name="place_id" label="Место" type="select">
        <option value="">Выберите место</option>
        @foreach($places as $place)
            <option value="{{ $place->id }}">ПК №{{ $place->number }} · {{ $place->zone === 'vip' ? 'VIP' : 'Основной зал' }}</option>
        @endforeach
    </x-admin.field>
    <x-admin.field name="reason" label="Причина блокировки" />
    <x-admin.field name="start_at" label="Начало" type="datetime-local" />
    <x-admin.field name="end_at" label="Окончание" type="datetime-local" />
</x-admin.form>

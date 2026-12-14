<?php

use App\Livewire\Forms\PlaceBlockForm;
use App\Models\Place;
use App\Models\PlaceBlock;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public PlaceBlockForm $form;
    public PlaceBlock $placeBlock;
    public $places = [];

    public function mount()
    {
        $this->places = Place::orderBy('number')->get();
        $this->form->placeBlock = $this->placeBlock;
        $this->form->place_id = $this->placeBlock->place_id;
        $this->form->start_at = $this->placeBlock->start_at
            ->format('Y-m-d\TH:i');
        $this->form->end_at = $this->placeBlock->end_at
            ->format('Y-m-d\TH:i');
        $this->form->reason = $this->placeBlock->reason;
    }

    public function update()
    {
        $this->form->update();

        return redirect()->route('placeBlock.show', $this->placeBlock->id);
    }

};
?>

<x-admin.form title="Редактирование блокировки" section="Блокировки"
              :back="route('placeBlock.index')" action="update">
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

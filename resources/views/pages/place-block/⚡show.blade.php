<?php

use App\Models\PlaceBlock;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {

    public PlaceBlock $placeBlock;

    public function delete()
    {
        $this->placeBlock->delete();
        return redirect()->route('placeBlock.index');
    }

};
?>

<div>
    <div class="mt-3 ml-3">
        ID блокировки: {{$placeBlock->id}}<br>
        ID места: {{$placeBlock->place_id}}<br>
        Номер места: {{$placeBlock->place->number}}<br>
        Дата начала блокировки: {{$placeBlock->start_at}}<br>
        Дата окончания блокировки: {{$placeBlock->end_at}}<br>
        Причина блокировки: {{$placeBlock->reason}}


    </div>
    <div class="flex gap-1 mt-3">
        <a href="{{route('placeBlock.index')}}" class="inline-flex px-2 py-1 border rounded mt-3 ml-3">Назад</a>
        <a href="{{route('placeBlock.edit', $placeBlock->id)}}" class="inline-flex px-2 py-1 border rounded mt-3 ml-3">Изменить условия блокировки</a>
        <button wire:click="delete" wire:confirm="Вы уверены что хотите отменить блокировку?" class="inline-flex px-2 py-1 border rounded mt-3 ml-3 cursor-pointer">Отменить блокировку</button>
    </div>
</div>

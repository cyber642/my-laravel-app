<?php

use App\Models\PlaceBlock;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public $placeBlocks = [];

    public function mount()
    {
        $this->placeBlocks = PlaceBlock::all();
    }
};
?>

<div>
    <div class="mt-3 ml-3">
        @foreach($placeBlocks as $placeBlock)
            <div>
                <a href="{{route('placeBlock.show', $placeBlock->id)}}">
                    Место №{{ $placeBlock->place->number }}<br>
                    Период блокировки:<br>
                    c: {{$placeBlock->start_at}} по: {{$placeBlock->end_at}}</a>
            </div>
        @endforeach
        <a href="{{route('placeBlock.create')}}" class="inline-flex items-center px-2 py-1 border rounded mt-2">
            Добавить блокировку
        </a>
    </div>
</div>

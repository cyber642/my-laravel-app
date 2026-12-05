<?php

use App\Models\Place;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public $places = [];

    public function mount()
    {
        $this->places = Place::all();
    }
};
?>

<div>
    <div class="mt-3 ml-3">
        <div>
            <a href="{{ route('place.create') }}" class="btn btn-dark">
                Создать место
            </a>
        </div>
        @foreach($places as $place)
            <div>
                <a href="{{ route('place.show', $place->id) }}">
                    {{ $place->number }}. {{ $place->zone }}
                </a>
            </div>
        @endforeach
    </div>
</div>
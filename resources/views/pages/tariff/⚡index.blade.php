<?php

use App\Models\Tariff;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public $tariffs = [];

    public function mount()
    {
        $this->tariffs = Tariff::all();
    }
};
?>

<div>
    <div class="mt-3 ml-3">
        <div><a href="{{ route('tariff.create') }}" class="btn btn-dark">Создать тариф</a></div>
        @foreach($tariffs as $tariff)
            <div><a href="{{ route('tariff.show', $tariff->id) }}">{{ $tariff->name }} - {{ $tariff->price }}₽</a></div>
        @endforeach
    </div>
</div>
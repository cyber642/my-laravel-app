<?php

use App\Models\Booking;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public $bookings = [];

    public function mount()
    {
        $this->bookings = Booking::with(['user', 'place'])->get();
    }
};
?>

<div>
    <div class="mt-3 ml-3">
        <div>
            <a href="{{ route('booking.create') }}" class="btn btn-dark">
                Создать бронирование
            </a>
        </div>
        @foreach($bookings as $booking)
            <div>
                <a href="{{ route('booking.show', $booking->id) }}">
                    {{ $booking->user->name }} -
                    место {{ $booking->place->number }} -
                    {{ $booking->starts_at->format('d.m.Y H:i') }}
                </a>
            </div>
        @endforeach
    </div>
</div>
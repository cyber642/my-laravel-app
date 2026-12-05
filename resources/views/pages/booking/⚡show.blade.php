<?php

use App\Models\Booking;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public Booking $booking;

    public function delete()
    {
        $this->booking->delete();
        return redirect()->route('booking.index');
    }
};
?>

<div class="mt-3 ml-3">
    <div>
        <div>Пользователь: {{ $booking->user->name }}</div>
        <div>Место: {{ $booking->place->number }}</div>
        <div>
            Начало: {{ $booking->starts_at->format('d.m.Y H:i') }}
        </div>
        <div>
            Окончание: {{ $booking->ends_at->format('d.m.Y H:i') }}
        </div>
        <div>
            Статус:
            {{ [
                'confirmed' => 'Подтверждено',
                'completed' => 'Завершено',
                'cancelled' => 'Отменено',
            ][$booking->status] }}
        </div>
    </div>
    <div>
        <a href="{{ route('booking.index') }}" class="btn btn-dark">Назад</a>
        <a href="{{ route('booking.edit', $booking->id) }}" class="btn btn-dark">
            Изменить
        </a>
        <button wire:click="delete" wire:confirm="Вы уверены?"
                class="inline-flex px-2 py-1 border rounded mt-3 ml-3 cursor-pointer">
            Удалить
        </button>
    </div>
</div>
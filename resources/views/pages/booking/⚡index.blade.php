<?php

use App\Livewire\Forms\BookingForm;
use App\Models\Booking;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $descending = true;

    public function delete($id)
    {
        BookingForm::delete($id);
        $this->resetPage();
    }

    public function toggleSort()
    {
        $this->descending = !$this->descending;
        $this->resetPage();
    }

    #[Computed]
    public function bookings()
    {
        $query = Booking::with(['user', 'place']);

        if (!auth()->user()->hasAnyRole(['admin', 'manager'])) {
            $query->where('user_id', auth()->id());
        }

        return $query->orderBy('starts_at', $this->descending ? 'desc' : 'asc')->latest('id')->paginate(10);
    }
};
?>

<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-semibold tracking-tight">Бронирования</h1>
        <button wire:click="toggleSort" class="text-sm font-medium text-teal-700">По началу {{ $descending ? '↓' : '↑' }}</button>
        @if(auth()->user()->hasAnyRole(['admin', 'manager']))
            <a href="{{ route('booking.create') }}" class="rounded-lg bg-[#313545] px-5 py-3 text-sm font-medium text-white hover:bg-slate-900">
                + Создать бронирование
            </a>
        @endif
    </div>
    <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white px-4 sm:px-6">
        @forelse($this->bookings as $booking)
            <div wire:key="booking-{{ $booking->id }}" class="flex flex-wrap items-center gap-4 py-4">
                <a class="grid min-w-0 flex-1 items-center gap-1 break-words hover:text-teal-700 md:grid-cols-2 md:gap-4"
                   href="{{ route('booking.show', $booking->id) }}">
                    <span>
                        <strong class="block font-semibold">Бронь №{{ $booking->id }} · ПК №{{ $booking->place->number }}</strong>
                        <span class="text-sm text-slate-500">{{ $booking->user->name }} · {{ $booking->starts_at->format('d.m.Y H:i') }}</span>
                    </span>
                    <span class="text-sm text-slate-600 md:text-right">{{ ['confirmed'=>'Подтверждено', 'completed'=>'Завершено', 'cancelled'=>'Отменено'][$booking->status] ?? $booking->status }}</span>
                </a>
                @if(auth()->user()->hasAnyRole(['admin', 'manager']))
                    <a href="{{ route('booking.edit', $booking->id) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-teal-700 hover:bg-teal-50">Изменить</a>
                    @if($booking->paid_amount === null)
                        <button wire:click="delete({{ $booking->id }})" wire:confirm="Удалить бронь?"
                            class="text-sm font-medium text-rose-700 hover:underline">Удалить</button>
                    @endif
                @else
                    <a href="{{ route('booking.show', $booking->id) }}" class="text-sm text-teal-700 hover:underline">Открыть →</a>
                @endif
            </div>
        @empty
            <p class="py-8 text-center text-slate-500">Пока нет записей.</p>
        @endforelse
    </div>
    {{ $this->bookings->links('components.pagination') }}
</main>

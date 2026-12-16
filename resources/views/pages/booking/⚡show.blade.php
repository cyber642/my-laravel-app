<?php

use App\Livewire\Forms\BookingForm;
use App\Models\Booking;
use Livewire\Component;

new class extends Component {
    public Booking $booking;

    public function mount()
    {
        abort_unless(
            auth()->user()->hasAnyRole(['admin', 'manager']) || $this->booking->user_id === auth()->id(),
            403
        );
    }

    public function delete()
    {
        BookingForm::delete($this->booking->id);

        return redirect()->route('booking.index');
    }
};
?>

<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
    <a href="{{ route('booking.index') }}" class="text-sm font-medium text-teal-700 hover:underline">← Бронирования</a>
    <h1 class="mb-6 mt-3 break-words text-2xl font-semibold tracking-tight sm:text-3xl">Бронь №{{ $booking->id }} · ПК №{{ $booking->place->number }}</h1>
    <section class="rounded-2xl border border-slate-200 bg-white px-5 py-3 sm:px-8">
        <dl class="divide-y divide-slate-100">
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Пользователь</dt>
                <dd class="min-w-0 break-words font-medium">{{ $booking->user->name }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Начало</dt>
                <dd class="min-w-0 break-words font-medium">{{ $booking->starts_at->format('d.m.Y H:i') }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Окончание</dt>
                <dd class="min-w-0 break-words font-medium">{{ $booking->ends_at->format('d.m.Y H:i') }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Статус</dt>
                <dd class="min-w-0 break-words font-medium">{{ ['confirmed'=>'Подтверждено', 'completed'=>'Завершено', 'cancelled'=>'Отменено'][$booking->status] ?? $booking->status }}</dd>
            </div>
            @if($booking->paid_amount !== null)
                <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                    <dt class="text-slate-500">Кошелёк</dt>
                    <dd>{{ $booking->refunded_at ? 'Возвращено' : 'Оплачено' }} {{ $booking->paid_amount }} ₽</dd>
                </div>
            @endif
        </dl>
        @if(auth()->user()->hasAnyRole(['admin', 'manager']))
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 py-4 text-sm font-medium">
                <a href="{{ route('booking.edit', $booking->id) }}" class="rounded-lg bg-[#313545] px-5 py-3 text-white hover:bg-slate-900">Изменить</a>
                @if($booking->paid_amount === null)
                <button wire:click="delete" wire:confirm="Удалить бронь?" class="rounded-lg px-4 py-3 text-rose-700 hover:bg-rose-50">Удалить</button>
                @endif
            </div>
        @endif
    </section>
</main>

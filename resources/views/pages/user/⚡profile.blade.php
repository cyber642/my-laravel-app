<?php

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.main')] class extends Component {
    use WithPagination;

    public function with()
    {
        $user = auth()->user();
        return [
            'user' => $user,
            'bookings' => $user->bookings()->with('place')->orderByDesc('starts_at')->simplePaginate(8, ['*'], 'bookings'),
            'transactions' => $user->transactions()->with('wallet')->latest('id')->simplePaginate(8, ['*'], 'operations'),
        ];
    }
};
?>

<main class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6">
        @if(session('bookingCreated'))
            <p role="status" class="rounded-xl bg-teal-100 p-4 text-teal-900">{{ session('bookingCreated') }}</p>
        @endif
        <div class="flex flex-wrap items-center justify-between gap-5">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight">Личный кабинет</h1>
                <p class="mt-2 text-slate-600">{{ $user->name }}</p>
            </div>
            <div class="w-full rounded-xl bg-[#313545] px-6 py-4 text-white sm:w-72">
                <p class="text-sm text-teal-200">Баланс</p>
                <p class="mt-1 text-2xl font-semibold">{{ number_format($user->wallet->balanceFloat, 2, ',', ' ') }} ₽</p>
            </div>
        </div>
        <div class="grid items-start gap-6 lg:grid-cols-[1.25fr_1fr]">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-xl font-semibold">Мои брони</h2>
                    <a class="text-sm font-semibold text-teal-700 hover:underline" href="{{ route('booking.map') }}">Новая бронь →</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($bookings as $booking)
                        <a href="{{ route('booking.show', $booking) }}" class="flex flex-wrap items-center justify-between gap-2 py-4 hover:text-teal-700">
                            <div>
                                <h3 class="font-medium">ПК №{{ $booking->place?->number ?? '—' }}</h3>
                                <p class="mt-1 text-sm text-slate-500">{{ $booking->starts_at->format('d.m.Y H:i') }} — {{ $booking->ends_at->format($booking->ends_at->isSameDay($booking->starts_at) ? 'H:i' : 'd.m.Y H:i') }}</p>
                            </div>
                            <span class="rounded-md bg-slate-100 px-2 py-1 text-xs text-slate-700">
                                {{ $booking->status === 'cancelled' ? 'Отменена' : ($booking->status === 'completed' || $booking->ends_at->isPast() ? 'Завершена' : 'Подтверждена') }}
                            </span>
                        </a>
                    @empty
                        <p class="py-4 text-sm text-slate-500">У вас пока нет броней.</p>
                    @endforelse
                </div>
                {{ $bookings->links() }}
            </section>
            <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                <h2 class="mb-4 text-xl font-semibold">История операций</h2>
                <div class="divide-y divide-slate-100">
                    @forelse($transactions as $transaction)
                        @php($deposit = $transaction->type === 'deposit')
                        <div class="flex flex-wrap items-center justify-between gap-2 py-4">
                            <div>
                                <h3 class="font-medium">{{ $deposit ? 'Пополнение' : 'Списание' }}</h3>
                                <p class="mt-1 text-sm text-slate-500">{{ $transaction->created_at->format('d.m.Y H:i') }} {{ $transaction->confirmed ? '' : '· Не подтверждено' }}</p>
                            </div>
                            <span @class(['font-semibold tabular-nums', 'text-teal-700' => $deposit])>
                                {{ $deposit ? '+' : '−' }}{{ number_format(abs($transaction->amountFloat), 2, ',', ' ') }} ₽
                            </span>
                        </div>
                    @empty
                        <p class="py-4 text-sm text-slate-500">Пополнений и списаний пока нет.</p>
                    @endforelse
                </div>
                {{ $transactions->links() }}
            </section>
        </div>
    </div>
</main>

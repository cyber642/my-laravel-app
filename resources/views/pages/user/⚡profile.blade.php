<?php

use App\Livewire\Forms\WalletForm;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public WalletForm $form;

    public function toggleTopUp()
    {
        $this->resetValidation();
        if ($this->form->paymentKey) {
            $this->form->reset();
        } else {
            $this->form->startPayment();
        }
    }

    public function topUp()
    {
        abort_unless(auth()->check() && app()->environment('local', 'testing'), 403);
        if (!$this->form->paymentKey) {
            return;
        }

        $this->form->store();

        $this->resetPage('operations');
        session()->flash('topUpSuccess', 'Кошелёк пополнен.');
    }

    #[Computed]
    public function bookings()
    {
        return auth()->user()->bookings()->with('place')->latest('starts_at')->latest('id')
            ->paginate(8, ['*'], 'bookings');
    }

    #[Computed]
    public function transactions()
    {
        return auth()->user()->transactions()->with('wallet')->latest('id')
            ->paginate(8, ['*'], 'operations');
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
                <p class="mt-2 text-slate-600">{{ auth()->user()->name }}</p>
            </div>
            <div class="w-full rounded-xl bg-[#313545] px-6 py-4 text-white sm:w-72">
                <p class="text-sm text-teal-200">Баланс</p>
                <p class="mt-1 text-2xl font-semibold">{{ number_format(auth()->user()->wallet->balanceFloat, 2, ',', ' ') }} ₽</p>
                @if(app()->environment('local', 'testing'))
                    @if($form->paymentKey)
                        <form wire:submit="topUp" class="mt-4 space-y-3 text-sm">
                            <label class="block">Сумма в рублях
                                <input type="number" wire:model="form.amount" min="50" max="1000000" step="0.01"
                                       placeholder="500" required class="mt-1 w-full rounded-lg border-0 text-slate-900 focus:ring-teal-300">
                            </label>
                            @error('form.amount')
                                <p role="alert" class="text-rose-200">{{ $message }}</p>
                            @enderror
                            <div class="flex items-center gap-4">
                                <button type="submit" wire:loading.attr="disabled"
                                        class="rounded-lg bg-teal-300 px-4 py-2 font-semibold text-slate-900 hover:bg-teal-200 disabled:opacity-50">Пополнить</button>
                                <button type="button" wire:click="toggleTopUp" wire:loading.attr="disabled">Отмена</button>
                            </div>
                            <p class="text-xs text-slate-300">Учебное пополнение без реального списания.</p>
                        </form>
                    @else
                        @if(session('topUpSuccess'))
                            <p role="status" class="mt-2 text-sm text-teal-200">{{ session('topUpSuccess') }}</p>
                        @endif
                        <button wire:click="toggleTopUp" class="mt-4 w-full rounded-lg bg-teal-300 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-teal-200">Пополнить</button>
                    @endif
                @endif
            </div>
        </div>
        <div class="grid items-start gap-6 lg:grid-cols-[1.25fr_1fr]">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-xl font-semibold">Мои брони</h2>
                    <a class="text-sm font-semibold text-teal-700 hover:underline" href="{{ route('booking.map') }}">Новая бронь →</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($this->bookings as $booking)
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
                {{ $this->bookings->links('components.pagination') }}
            </section>
            <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                <h2 class="mb-4 text-xl font-semibold">История операций</h2>
                <div class="divide-y divide-slate-100">
                    @forelse($this->transactions as $transaction)
                        @php($deposit = $transaction->type === 'deposit')
                        <div class="flex flex-wrap items-center justify-between gap-2 py-4">
                            <div>
                                <h3 class="font-medium">{{ $transaction->meta['description'] ?? ($deposit ? 'Пополнение' : 'Списание') }}</h3>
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
                {{ $this->transactions->links('components.pagination') }}
            </section>
        </div>
    </div>
</main>

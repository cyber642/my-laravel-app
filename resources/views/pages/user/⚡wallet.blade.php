<?php

use App\Livewire\Forms\AdminWalletForm;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

new class extends Component {
    use WithPagination, WithoutUrlPagination;

    public AdminWalletForm $form;
    public array $users = [];
    public ?User $account = null;

    public function mount()
    {
        $this->form->startOperation();
        $this->users = User::orderBy('name')->get(['id', 'name', 'email'])->toArray();
    }

    public function updatedFormUserId()
    {
        $this->form->reset('amount', 'operation');
        $this->form->startOperation();
        $this->resetValidation();
        $this->resetPage('operations');
        $this->account = User::find((int) $this->form->userId);
    }

    public function save()
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        $this->form->store();
        $this->account->refresh();
        $this->resetPage('operations');

        session()->flash('walletMessage', 'Операция выполнена. Баланс обновлён.');
    }

    #[Computed]
    public function transactions()
    {
        return $this->account->transactions()->with('wallet')->latest('id')->paginate(10, ['*'], 'operations');
    }
};
?>

<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
    <a class="text-sm text-teal-700" href="{{ route('user.index') }}">← Пользователи</a>
    <h1 class="mb-5 mt-3 text-3xl font-semibold">Кошельки</h1>
    <form wire:submit="save" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 text-sm">
        <label class="block">Пользователь
            <select wire:model.live="form.userId" class="mt-2 w-full rounded-lg border-slate-300 text-sm">
                <option value="">Выберите пользователя</option>
                @foreach($users as $user)
                    <option value="{{ $user['id'] }}">{{ $user['name'] }} · {{ $user['email'] }}</option>
                @endforeach
            </select>
        </label>
        @if($account)
            <p class="rounded-lg bg-slate-50 p-4 font-semibold">Баланс · {{ number_format($account->wallet->balanceFloat, 2, ',', ' ') }} ₽</p>
        @endif
        <div class="grid gap-4 sm:grid-cols-2">
            <label>Операция
                <select wire:model="form.operation" class="mt-2 w-full rounded-lg border-slate-300 text-sm">
                    <option value="deposit">Пополнить</option>
                    <option value="withdraw">Списать</option>
                </select>
            </label>
            <label>Сумма в рублях
                <input type="number" wire:model="form.amount" min="0.01" step="0.01" required class="mt-2 w-full rounded-lg border-slate-300 text-sm">
            </label>
        </div>
        @if($errors->any())
            <p role="alert" class="text-rose-700">{{ $errors->first() }}</p>
        @endif
        @if(session('walletMessage'))
            <p role="status" class="text-teal-700">{{ session('walletMessage') }}</p>
        @endif
        <button wire:confirm="Подтвердить изменение баланса?" wire:loading.attr="disabled" @disabled(!$account)
                class="rounded-lg bg-[#313545] px-5 py-3 font-medium text-white disabled:opacity-50">Выполнить операцию</button>
    </form>
    @if($account)
        <h2 class="mb-3 mt-6 text-xl font-semibold">История операций</h2>
        <div class="divide-y divide-slate-100 rounded-xl border border-slate-200 bg-white px-5 text-sm">
            @forelse($this->transactions as $entry)
                <div class="flex flex-wrap justify-between gap-2 py-4">
                    <span>{{ $entry->created_at->format('d.m.Y H:i') }} · {{ $entry->meta['description'] ?? 'Кошелёк' }}</span>
                    <strong>{{ $entry->type === 'deposit' ? '+' : '−' }}{{ number_format(abs($entry->amountFloat), 2, ',', ' ') }} ₽</strong>
                </div>
            @empty
                <p class="py-4 text-slate-500">Операций пока нет.</p>
            @endforelse
        </div>
        {{ $this->transactions->links('components.pagination') }}
    @endif
</main>

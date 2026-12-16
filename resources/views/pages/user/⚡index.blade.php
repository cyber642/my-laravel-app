<?php

use App\Livewire\Forms\UserForm;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $descending = false;

    public function delete($id)
    {
        UserForm::delete($id);
        $this->resetValidation('delete');
        $this->resetPage();
    }

    public function toggleSort()
    {
        $this->descending = !$this->descending;
        $this->resetPage();
    }

    #[Computed]
    public function users()
    {
        return User::with(['roles', 'wallet'])->orderBy('name', $this->descending ? 'desc' : 'asc')->orderBy('id')->paginate(10);
    }


};
?>

<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-semibold tracking-tight">Пользователи</h1>
        <button wire:click="toggleSort" class="text-sm font-medium text-teal-700">По имени {{ $descending ? '↓' : '↑' }}</button>
        @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('user.create') }}" class="rounded-lg bg-[#313545] px-5 py-3 text-sm font-medium text-white hover:bg-slate-900">
                + Создать пользователя
            </a>
        @endif
    </div>
    @error('delete')
        <p role="alert" class="mb-4 text-sm text-rose-700">{{ $message }}</p>
    @enderror
    <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white px-4 sm:px-6">
        @forelse($this->users as $user)
            <div wire:key="user-{{ $user->id }}" class="flex flex-wrap items-center gap-4 py-4">
                <a class="grid min-w-0 flex-1 items-center gap-1 break-words hover:text-teal-700 md:grid-cols-2 md:gap-4"
                   href="{{ route('user.show', $user->id) }}">
                    <span>
                        <strong class="block font-semibold">{{ $user->name }}</strong>
                        <span class="text-sm text-slate-500">{{ $user->getRoleNames()->join(', ') ?: 'Без роли' }}</span>
                    </span>
                    <span class="text-sm text-slate-600 md:text-right">{{ number_format($user->wallet->balanceFloat, 2, ',', ' ') }} ₽</span>
                </a>
                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('user.edit', $user->id) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-teal-700 hover:bg-teal-50">Изменить</a>
                    @unless($user->is(auth()->user()))
                        <button wire:click="delete({{ $user->id }})" wire:confirm="Удалить пользователя №{{ $user->id }}?"
                            class="text-sm font-medium text-rose-700 hover:underline">Удалить</button>
                    @endunless
                @else
                    <a href="{{ route('user.show', $user->id) }}" class="text-sm text-teal-700 hover:underline">Открыть →</a>
                @endif
            </div>
        @empty
            <p class="py-8 text-center text-slate-500">Пока нет записей.</p>
        @endforelse
    </div>
    {{ $this->users->links('components.pagination') }}
</main>

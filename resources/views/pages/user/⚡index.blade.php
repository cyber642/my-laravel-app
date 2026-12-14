<?php

use App\Models\User;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {
    public $users = [];

    public function mount()
    {
        $this->users = User::with(['roles', 'wallet'])->get();
    }


};
?>

<main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-semibold tracking-tight">Пользователи</h1>
        @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('user.create') }}" class="rounded-lg bg-[#313545] px-5 py-3 text-sm font-medium text-white hover:bg-slate-900">
                + Создать пользователя
            </a>
        @endif
    </div>
    <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white px-4 sm:px-6">
        @forelse($users as $user)
            <div class="flex items-center gap-4 py-4">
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
                @else
                    <a href="{{ route('user.show', $user->id) }}" class="text-sm text-teal-700 hover:underline">Открыть →</a>
                @endif
            </div>
        @empty
            <p class="py-8 text-center text-slate-500">Пока нет записей.</p>
        @endforelse
    </div>
</main>

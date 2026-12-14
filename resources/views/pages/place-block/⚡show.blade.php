<?php

use App\Models\PlaceBlock;
use Livewire\Component;

new #[\Livewire\Attributes\Layout("layouts.main")] class extends Component {

    public PlaceBlock $placeBlock;

    public function delete()
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        $this->placeBlock->delete();

        return redirect()->route('placeBlock.index');
    }

};
?>

<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
    <a href="{{ route('placeBlock.index') }}" class="text-sm font-medium text-teal-700 hover:underline">← Блокировки</a>
    <h1 class="mb-6 mt-3 break-words text-2xl font-semibold tracking-tight sm:text-3xl">Блокировка №{{ $placeBlock->id }} · ПК №{{ $placeBlock->place->number }}</h1>
    <section class="rounded-2xl border border-slate-200 bg-white px-5 py-3 sm:px-8">
        <dl class="divide-y divide-slate-100">
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">ID места</dt>
                <dd class="min-w-0 break-words font-medium">{{ $placeBlock->place_id }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Начало</dt>
                <dd class="min-w-0 break-words font-medium">{{ $placeBlock->start_at->format('d.m.Y H:i') }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Окончание</dt>
                <dd class="min-w-0 break-words font-medium">{{ $placeBlock->end_at->format('d.m.Y H:i') }}</dd>
            </div>
            <div class="grid gap-1 py-4 sm:grid-cols-[11rem_1fr]">
                <dt class="text-slate-500">Причина</dt>
                <dd class="min-w-0 break-words font-medium">{{ $placeBlock->reason }}</dd>
            </div>
        </dl>
        @if(auth()->user()->hasRole('admin'))
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 py-4 text-sm font-medium">
                <a href="{{ route('placeBlock.edit', $placeBlock->id) }}" class="rounded-lg bg-[#313545] px-5 py-3 text-white hover:bg-slate-900">Изменить</a>
                <button wire:click="delete" wire:confirm="Отменить блокировку?" class="rounded-lg px-4 py-3 text-rose-700 hover:bg-rose-50">Отменить блокировку</button>
            </div>
        @endif
    </section>
</main>

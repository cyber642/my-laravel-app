@props(['title', 'section', 'back', 'action'])

<main class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
    <a href="{{ $back }}" class="text-sm font-medium text-teal-700 hover:underline">← {{ $section }}</a>
    <h1 class="mb-6 mt-3 text-2xl font-semibold tracking-tight sm:text-3xl">{{ $title }}</h1>
    <form wire:submit="{{ $action }}" class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-8">
        <div class="grid gap-5 sm:grid-cols-2">
            {{ $slot }}
        </div>
        <div class="mt-7 flex items-center gap-5 border-t border-slate-100 pt-5 text-sm font-medium">
            <button type="submit" wire:loading.attr="disabled" class="rounded-lg bg-[#313545] px-6 py-3 text-white hover:bg-slate-900 disabled:opacity-60">
                {{ $action === 'save' ? 'Создать' : 'Сохранить' }}
            </button>
            <a href="{{ $back }}" class="text-slate-600 hover:text-teal-700">Отмена</a>
        </div>
    </form>
</main>

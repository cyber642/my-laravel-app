@if($paginator->hasPages())
    <nav class="mt-4 flex flex-wrap items-center justify-center gap-1 text-sm" aria-label="Страницы списка">
        <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')"
                @disabled($paginator->onFirstPage()) wire:loading.attr="disabled"
                class="rounded-lg px-3 py-2 text-teal-700 enabled:hover:bg-teal-50 disabled:text-slate-400">Назад</button>

        @foreach($elements as $element)
            @if(is_string($element))
                <span class="px-1 text-slate-400">{{ $element }}</span>
            @else
                @foreach($element as $number => $url)
                    <button type="button" wire:key="{{ $paginator->getPageName() }}-page-{{ $number }}"
                            wire:click="gotoPage({{ $number }}, '{{ $paginator->getPageName() }}')"
                            wire:loading.attr="disabled" aria-label="Страница {{ $number }}"
                            @if($paginator->currentPage() === $number) aria-current="page" @endif
                            @class(['min-w-9 rounded-lg px-2 py-2 font-medium',
                                'bg-[#313545] text-white' => $paginator->currentPage() === $number,
                                'bg-white text-slate-700 hover:bg-teal-50' => $paginator->currentPage() !== $number])>
                        {{ $number }}
                    </button>
                @endforeach
            @endif
        @endforeach

        <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')"
                @disabled(!$paginator->hasMorePages()) wire:loading.attr="disabled"
                class="rounded-lg px-3 py-2 text-teal-700 enabled:hover:bg-teal-50 disabled:text-slate-400">Далее</button>
    </nav>
@endif

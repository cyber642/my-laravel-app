<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Cyber Club' }}</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
<header class="bg-[#313545] text-sm text-white">
    <nav class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 px-4 sm:px-6 lg:gap-x-10">
        <a href="{{ route('main.index') }}" class="flex items-center gap-2 py-3">
            <img src="{{ asset('images/logos/cyber-club-navbar.svg') }}" width="38" height="38" alt="Cyber Club">
            <span class="hidden text-lg font-semibold sm:block">Cyber Club</span>
        </a>
        <div class="order-last flex w-full flex-wrap gap-x-3 sm:gap-x-6 md:order-none md:w-auto">
            <a href="{{ route('main.index') }}" @class(['border-b-2 py-3 md:py-6',
                'border-teal-300 text-teal-200' => request()->routeIs('main.index'),
                'border-transparent text-slate-200 hover:text-white' => !request()->routeIs('main.index')])>Главная</a>
            @unless(auth()->user()?->hasAnyRole(['admin', 'manager']))
                <a href="{{ route('booking.map') }}" @class(['border-b-2 py-3 md:py-6',
                    'border-teal-300 text-teal-200' => request()->routeIs('booking.map'),
                    'border-transparent text-slate-200 hover:text-white' => !request()->routeIs('booking.map')])>Бронирование</a>
                @auth
                    @foreach(['game' => 'Игры', 'tariff' => 'Тарифы'] as $section => $label)
                        <a href="{{ route($section.'.index') }}" @class(['border-b-2 py-3 md:py-6',
                            'border-teal-300 text-teal-200' => request()->routeIs($section.'.*'),
                            'border-transparent text-slate-200 hover:text-white' => !request()->routeIs($section.'.*')])>{{ $label }}</a>
                    @endforeach
                @endauth
            @endunless
            @if(auth()->user()?->hasAnyRole(['admin', 'manager']))
                <details class="group relative z-30">
                    <summary class="flex cursor-pointer list-none items-center gap-2 py-3 font-medium hover:text-teal-200 group-open:text-teal-200 md:py-6">
                        {{ auth()->user()->hasRole('admin') ? 'Админ-панель' : 'Панель менеджера' }}
                        <svg class="h-4 w-4 group-open:rotate-180" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 8 5 5 5-5"/></svg>
                    </summary>
                    <div class="absolute right-0 top-full w-52 rounded-xl border border-slate-200 bg-white p-2 text-slate-800 shadow-lg md:left-0">
                        @foreach(['place.index' => 'Места', 'placeBlock.index' => 'Блокировки', 'game.index' => 'Игры', 'tariff.index' => 'Тарифы', 'booking.index' => 'Бронирования', 'user.index' => 'Пользователи'] as $name => $label)
                            <a href="{{ route($name) }}" @class(['block rounded-lg px-4 py-2.5 hover:bg-slate-100',
                                'bg-teal-50 font-semibold text-teal-800' => request()->routeIs(str_replace('.index', '.*', $name))])>{{ $label }}</a>
                        @endforeach
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('wallet.index') }}" class="block rounded-lg px-4 py-2.5 hover:bg-slate-100">Кошельки</a>
                        @endif
                    </div>
                </details>
            @endif
        </div>
        <div class="ml-auto flex items-center gap-3 sm:gap-5">
            @auth
                <span class="hidden max-w-36 truncate text-slate-300 lg:block">{{ auth()->user()->name }}</span>
                <a href="{{ route('userProfile') }}" class="rounded-lg border border-white/30 px-3 py-2 hover:bg-white/10">Личный кабинет</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-slate-200 hover:text-white">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-lg border border-white/30 px-5 py-2 hover:bg-white/10">Войти</a>
            @endauth
        </div>
    </nav>
</header>
{{ $slot }}
@livewireScripts
</body>
</html>

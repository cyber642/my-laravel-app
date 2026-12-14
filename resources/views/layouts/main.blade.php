<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body>
<nav class="flex justify-content-start px-6 py-3" style="background: rgba(13, 18, 35, 0.85);">
    <a class="flex items-center gap-2" href="{{ route('main.index') }}">
        <img src="{{ asset('images/logos/cyber-club-navbar.svg') }}" alt="Logo" width="35" height="35">
        <span class="text-xl font-light text-white">Главная</span>
    </a>

    @auth
        <ul class="flex flex-wrap items-center gap-6 pl-6">
            @if(auth()->user()->hasAnyRole(['admin', 'manager']))
                <li><a href="{{ route('dashboard') }}" class="text-xl font-light text-white/80 hover:text-white">Дашборд</a></li>
                <li><a href="{{ route('place.index') }}" class="text-xl font-light text-white/80 hover:text-white">Места</a></li>
                <li><a href="{{ route('placeBlock.index') }}" class="text-xl font-light text-white/80 hover:text-white">Блокировки</a></li>
                <li><a href="{{ route('game.index') }}" class="text-xl font-light text-white/80 hover:text-white">Игры</a></li>
                <li><a href="{{ route('tariff.index') }}" class="text-xl font-light text-white/80 hover:text-white">Тарифы</a></li>
                <li><a href="{{ route('booking.index') }}" class="text-xl font-light text-white/80 hover:text-white">Бронирования</a></li>
                <li><a href="{{ route('user.index') }}" class="text-xl font-light text-white/80 hover:text-white">Пользователи</a></li>
            @else
                <li><a href="{{ route('tariff.index') }}" class="text-xl font-light text-white/80 hover:text-white">Тарифы</a></li>
                <li><a href="{{ route('booking.index') }}" class="text-xl font-light text-white/80 hover:text-white">Бронирование</a></li>
            @endif
        </ul>

        <div class="flex items-center gap-4 ml-auto">
            <span class="text-white/60 text-sm">{{ auth()->user()->name }}</span>
            <a href="{{ route('userProfile') }}"
               class="text-white/80 hover:text-white text-sm">
                Личный кабинет
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-white/80 hover:text-white text-sm">Выйти</button>
            </form>

        </div>
    @endauth
    @guest
        <a href="{{ route('login') }}"
           class="ml-auto self-center text-white/80 hover:text-white text-sm">
            Войти
        </a>
    @endguest
</nav>

{{$slot}}

@livewireScripts
</body>
</html>

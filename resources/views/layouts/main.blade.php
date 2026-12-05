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
<span style="display:none">LAYOUT_MAIN</span>
<nav class="flex justify-content-start px-6 py-3" style="background: rgba(13, 18, 35, 0.85);">
    <a class="flex items-center gap-2" href="{{ route('main.index') }}">
        <img src="{{ asset('images/logos/cyber-club-navbar.svg') }}" alt="Logo" width="35" height="35">
        <span class="text-xl font-light text-white">Главная</span>
    </a>

    <ul class="flex flex-wrap items-center gap-6 pl-6">
        <li><a href="{{route('place.index')}}" class="text-xl font-light text-white/80 hover:text-white">Места</a></li>
        <li><a href="{{route('user.index')}}" class="text-xl font-light text-white/80 hover:text-white">Пользователи</a>
        </li>
        <li><a href="{{route('tariff.index')}}" class="text-xl font-light text-white/80 hover:text-white">Тарифы</a>
        </li>
        <li><a href="{{route('game.index')}}" class="text-xl font-light text-white/80 hover:text-white">Игры</a></li>
        <li><a href="{{route('booking.index')}}"
               class="text-xl font-light text-white/80 hover:text-white">Бронирование</a></li>
        {{-- Пока оставлю тут, потом переместить под отдельный функционал админа --}}
{{--        <li><a href="{{route('placeBlock.index')}}"--}}
{{--               class="text-xl font-light text-white/80 hover:text-white no-underline">Блокировки</a></li>--}}
    </ul>
</nav>
{{$slot}}

@livewireScripts
</body>
</html>

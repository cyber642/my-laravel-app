<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Главная</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>


<nav class="flex items-center justify-between px-6 py-3" style="background: rgba(13, 18, 35, 0.85); backdrop-filter: blur(6px);">
        <a class="flex items-center gap-2 text-white/90 no-underline" href="{{ route('main.index') }}">
            <img src="{{ asset('images/logos/cyber-club-navbar.svg') }}" alt="Logo" width="35" height="35">
            <span class="text-xl font-light text-white/90">Главная</span>
        </a>

        <ul class="flex flex-wrap items-center gap-6">
            <li><a href="{{route('place.index')}}" class="text-xl font-light text-white/70 hover:text-white no-underline">Места</a></li>
            <li><a href="{{route('user.index')}}" class="text-xl font-light text-white/70 hover:text-white no-underline">Пользователи</a></li>
            <li><a href="{{route('tariff.index')}}" class="text-xl font-light text-white/70 hover:text-white no-underline">Тарифы</a></li>
            <li><a href="{{route('game.index')}}" class="text-xl font-light text-white/70 hover:text-white no-underline">Игры</a></li>
            <li><a href="{{route('booking.index')}}" class="text-xl font-light text-white/70 hover:text-white no-underline">Бронирование</a></li>
            {{-- Пока оставлю тут, потом переместить под отдельный функционал админа --}}
            <li><a href="{{route('placeBlock.index')}}" class="text-xl font-light text-white/70 hover:text-white no-underline">Блокировки</a></li>

        </ul>
    </nav>


<section class="section-full">
    <div class="container py-4">
        @yield('content')
    </div>
</section>


<section class="section-full">
    <div class="container-fluid py-4">
        @yield('index')
    </div>
</section>

@stack('scripts')
</body>
</html>

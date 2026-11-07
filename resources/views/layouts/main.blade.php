<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Главная</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
<div>
    <div>
        <nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{route('main.index')}}">Главная</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText"
                        aria-controls="navbarText" aria-expanded="false" aria-label="Переключатель навигации">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarText">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="{{route('place.index')}}">Места</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('user.index')}}">Пользователи</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('tariff.index')}}">Тарифы</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('game.index')}}">Игры</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('booking.index')}}">Бронирование</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <div class="container mt-4">
        @yield('content')
    </div>
    <div class="container-fluid mt-4">@yield('index')</div>

</div>

</body>
</html>

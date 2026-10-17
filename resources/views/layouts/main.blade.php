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
               <a class="navbar-brand" href="{{route('place.index')}}">Название и лого</a>
               <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Переключатель навигации">
                   <span class="navbar-toggler-icon"></span>
               </button>
               <div class="collapse navbar-collapse" id="navbarText">
                   <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                       <li class="nav-item">
                           <a class="nav-link active" aria-current="page" href="{{route('place.index')}}">Главная</a>
                       </li>
                       <li class="nav-item">
                           <a class="nav-link" href="#">Рекомендуемые</a>
                       </li>
                       <li class="nav-item">
                           <a class="nav-link" href="#">Цена</a>
                       </li>
                   </ul>
                   <span class="navbar-text">
        Что то можно сюда сунуть
      </span>
               </div>
           </div>
       </nav>
   </div>
    @yield('content')
</div>

</body>
</html>

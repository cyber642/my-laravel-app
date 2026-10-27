@extends('layouts.main')
@section('content')
    <div>
        <form action="{{route('user.store')}}" method="post">
            @csrf
            <div class="row mb-3">
                <label for="name" class="form-label">Имя</label>
                <input type="text" name="name" class="form-control" id="name" placeholder="Введите ваше имя">
            </div>
            <div class="row mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" name="email" class="form-control" id="email" placeholder="Email">
            </div>
            <div class="row mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="text" name="password" class="form-control" id="password" placeholder="Password">
            </div>
            <div class="row mb-3">
                <label for="phone" class="form-label">Телефон</label>
                <input type="number" name="phone" class="form-control" id="phone" placeholder="Phone">
            </div>

            <button type="submit" class="btn btn-danger mt-3">Создать</button>

            <a href="{{route('user.index')}}" class="btn btn-dark">назад</a>
        </form>


    </div>
@endsection

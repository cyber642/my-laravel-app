@extends('layouts.main')
@section('content')
    <div>
        <form action="{{route('user.update', $user->id)}}" method="post">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <label for="name" class="form-label">Имя</label>
                <input type="text" name="name" class="form-control" id="name" value="{{$user->name}}">
            </div>
            <div class="row mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" name="email" class="form-control" id="email" value="{{$user->email}}">
            </div>
            <div class="row mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="text" name="password" class="form-control" id="password" value="{{$user->password}}">
            </div>
            <div class="row mb-3">
                <label for="phone" class="form-label">Телефон</label>
                <input type="number" name="phone" class="form-control" id="phone" value="{{$user->phone}}">
            </div>

            <button type="submit" class="btn btn-danger mt-3">Изменить</button>

            <a href="{{route('user.index')}}" class="btn btn-dark mt-3">назад</a>
        </form>


    </div>
@endsection

@extends('layouts.main')
@section('content')
    <div>

        <div>
            ID: {{$user->id}}<br> Имя: {{$user->name}}<br> Email: {{$user->email}}<br> Phone: {{$user->phone}}
        </div>


        <a href="{{route('user.index')}}" class="btn btn-dark">назад</a>
        <a href="{{route('user.edit', $user->id)}}" class="btn btn-dark">изменить</a>
        <div>
            <form action="{{route('user.delete', $user->id)}}" method="post">
                @csrf
                @method('delete')
                <input type="submit" value="Удалить" class="btn btn-danger">
            </form>
        </div>


    </div>
@endsection

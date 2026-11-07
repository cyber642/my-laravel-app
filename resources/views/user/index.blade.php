@extends('layouts.main')
@section('index')
    <div>
        <div>
            <a href="{{route('user.create')}}" class="btn btn-dark">создать</a>
        </div>

        @foreach($users as $user)
            <div>
                <a href="{{route('user.show', $user->id)}}">{{$user->name}}_{{$user->role}} - {{$user->balance}}₽</a>
            </div>
        @endforeach

    </div>
@endsection

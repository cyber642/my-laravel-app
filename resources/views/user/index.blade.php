@extends('layouts.main')
@section('content')
    <div>
        <div>
            <a href="{{route('user.create')}}" class="btn btn-dark">создать</a>
        </div>

        @foreach($users as $user)
        <div>
            <a href="{{route('user.show', $user->id)}}">{{$user->name}}.{{$user->role}}</a>
        </div>
        @endforeach

    </div>
@endsection

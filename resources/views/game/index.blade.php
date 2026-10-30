@extends('layouts.main')
@section('content')
    <div>
        <div><a href="{{ route('game.create') }}" class="btn btn-dark">Создать игру</a></div>
        @foreach($games as $game)
            <div><a href="{{ route('game.show', $game->id) }}">{{ $game->name }}. {{ $game->genre }}</a></div>
        @endforeach
    </div>
@endsection

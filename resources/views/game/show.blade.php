@extends('layouts.main')
@section('content')
    <div>
        <div>{{ $game->name }}. {{ $game->genre }}</div>
        <div>{{ $game->description }}</div>
    </div>
    <div>
        <a href="{{ route('game.index') }}" class="btn btn-dark">Назад</a>
        <a href="{{ route('game.edit', $game->id) }}" class="btn btn-dark">Изменить</a>
        <div>
            <form action="{{ route('game.delete', $game->id) }}" method="post">
                @csrf
                @method('delete')
                <input type="submit" value="Удалить" class="btn btn-danger">
            </form>
        </div>
    </div>
@endsection

@extends('layouts.main')
@section('index')
    <div>
        <div>{{$place->number}}. {{$place->zone}}</div>
        <div>{{$place->cpu}}/{{$place->gpu}}/{{$place->ram_gb}}</div>
        <div>{{$place->status}}</div>
        <div>
            Игры:
            @forelse($place->games as $game)
                <span class="badge bg-secondary">{{ $game->name }}</span>
            @empty
                <span class="badge text-bg-danger">Нет игр</span>
            @endforelse
        </div>
    </div>
    <div>
        <a href="{{route('place.index')}}" class="btn btn-dark">Назад</a>
        <a href="{{route('place.edit', $place->id)}}" class="btn btn-dark">Изменить</a>
        <div>
            <form action="{{route('place.delete', $place->id)}}" method="post">
                @csrf
                @method('delete')
                <input type="submit" value="Удалить" class="btn btn-danger">
            </form>
        </div>

    </div>
@endsection


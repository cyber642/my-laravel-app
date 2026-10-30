@extends('layouts.main')
@section('content')
    <div>
        <div>{{$tariff->name}}</div>
        <div>{{$tariff->description}}</div>
        <div>Зона: {{$tariff->zone ?: 'Все зоны'}}</div>
        <div>Цена: {{$tariff->price}}</div>
    </div>
    <div>
        <a href="{{route('tariff.index')}}" class="btn btn-dark">Назад</a>
        <a href="{{route('tariff.edit', $tariff->id)}}" class="btn btn-dark">Изменить</a>
        <div>
            <form action="{{route('tariff.delete', $tariff->id)}}" method="post">
                @csrf
                @method('delete')
                <input type="submit" value="Удалить" class="btn btn-danger">
            </form>
        </div>
    </div>
@endsection
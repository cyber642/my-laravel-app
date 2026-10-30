@extends('layouts.main')
@section('content')
    <div>
        <div>{{$tariff->name}}</div>
        <div>{{$tariff->description}}</div>
        <div>Зона: {{$tariff->zone ?: 'Все зоны'}}</div>
        <div>Тип: {{$tariff->type}}</div>
        <div>Длительность: {{$tariff->duration_minutes}} мин.</div>
        <div>Цена: {{$tariff->price}}</div>
        <div>Активен: {{$tariff->is_active ? 'Да' : 'Нет'}}</div>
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
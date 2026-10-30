@extends('layouts.main')
@section('content')
    <div>
        <form action="{{route('tariff.update', $tariff->id)}}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Название тарифа</label>
                <input type="text" name="name" class="form-control" id="name" value="{{ $tariff->name }}" >
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Описание</label>
                <textarea name="description" class="form-control" id="description">{{ $tariff->description }}</textarea>
            </div>
            <div class="mb-3">
                <label for="zone" class="form-label">Зона</label>
                <select name="zone" class="form-select">
                    <option value="" {{ $tariff->zone == '' || $tariff->zone === null ? 'selected' : '' }}>Все зоны</option>
                    <option value="main" {{ $tariff->zone == 'main' ? 'selected' : '' }}>Main</option>
                    <option value="vip" {{ $tariff->zone == 'vip' ? 'selected' : '' }}>Vip</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Цена</label>
                <input type="number" name="price" class="form-control" id="price" value="{{$tariff->price}}" >
            </div>

            <button type="submit" class="btn btn-dark mt-3">Изменить</button>
            <a href="{{route('tariff.index')}}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
@endsection
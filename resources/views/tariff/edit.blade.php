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
                <label for="type" class="form-label">Тип тарифа</label>
                <select name="type" class="form-select">
                    <option value="hourly" {{ $tariff->type == 'hourly' ? 'selected' : '' }}>Почасовая ставка</option>
                    <option value="package" {{ $tariff->type == 'package' ? 'selected' : '' }}>Пакет</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="duration_minutes" class="form-label">Длительность (минуты)</label>
                <input type="number" name="duration_minutes" class="form-control" id="duration_minutes" value="{{$tariff->duration_minutes}}" >
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Цена</label>
                <input type="number" step="0.01" name="price" class="form-control" id="price" value="{{$tariff->price}}" >
            </div>
            <div class="mb-3">
                <label for="is_active" class="form-label">Активен</label>
                <select name="is_active" class="form-select">
                    <option value="1" {{ $tariff->is_active ? 'selected' : '' }}>Да</option>
                    <option value="0" {{ !$tariff->is_active ? 'selected' : '' }}>Нет</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="sort_order" class="form-label">Порядок сортировки</label>
                <input type="number" name="sort_order" class="form-control" id="sort_order" value="{{$tariff->sort_order}}" >
            </div>

            <button type="submit" class="btn btn-dark mt-3">Изменить</button>
            <a href="{{route('tariff.index')}}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
@endsection
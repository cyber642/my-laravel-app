@extends('layouts.main')
@section('content')
    <div>
        <form action="{{route('place.update', $place->id)}}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="number" class="form-label">Номер места</label>
                <input type="number" name="number" class="form-control" id="number" value="{{ $place->number }}" >
            </div>
            <div class="mb-3">
                <label for="zone" class="form-label">Зона</label>
                <select name="zone" class="form-select">
                    <option value="main" {{ $place->zone == 'main' ? 'selected' : '' }}>Main</option>
                    <option value="vip" {{ $place->zone == 'vip' ? 'selected' : '' }}>Vip</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="cpu" class="form-label">Модель процессора</label>
                <input type="text" name="cpu" class="form-control" id="cpu" value="{{$place->cpu}}" >
            </div>
            <div class="mb-3">
                <label for="gpu" class="form-label">Модель видеокарты</label>
                <input type="text" name="gpu" class="form-control" id="gpu" value="{{$place->gpu}}" >
            </div>
            <div class="mb-3">
                <label for="ram_gb" class="form-label">Количество ОЗУ</label>
                <input type="number" name="ram_gb" class="form-control" id="ram_gb" value="{{$place->ram_gb}}" >
            </div>
            <div class="mb-3">
                <label for="price_per_hour" class="form-label">Цена за час</label>
                <input type="number" name="price_per_hour" class="form-control" id="price_per_hour" value="{{$place->price_per_hour}}" >
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Статус</label>
                <select name="status" class="form-select">
                    <option value="available" {{ $place->status == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="occupied" {{ $place->status == 'occupied' ? 'selected' : '' }}>Occupied</option>
                    <option value="maintenance" {{ $place->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>


            <button type="submit" class="btn btn-dark mt-3">Изменить</button>
            <a href="{{route('place.index')}}" class="btn btn-dark mt-3">Назад</a>

        </form>
    </div>
@endsection


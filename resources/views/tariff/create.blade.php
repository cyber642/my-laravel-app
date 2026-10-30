@extends('layouts.main')
@section('content')
    <div>
        <form action="{{route('tariff.store')}}" method="post">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Название тарифа</label>
                <input type="text" name="name" class="form-control" id="name" placeholder="Название" >
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Описание</label>
                <textarea name="description" class="form-control" id="description" placeholder="Описание"></textarea>
            </div>
            <div class="mb-3">
                <label for="zone" class="form-label">Зона</label>
                <select name="zone" class="form-select">
                    <option selected disabled>Выберите зону</option>
                    <option value="">Все зоны</option>
                    <option value="main">Main</option>
                    <option value="vip">Vip</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Цена</label>
                <input type="number" name="price" class="form-control" id="price" placeholder="Цена" >
            </div>

            <button type="submit" class="btn btn-dark mt-3">Создать</button>
            <a href="{{route('tariff.index')}}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
@endsection
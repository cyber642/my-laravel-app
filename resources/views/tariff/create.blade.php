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
                <label for="type" class="form-label">Тип тарифа</label>
                <select name="type" class="form-select">
                    <option value="hourly">Почасовая ставка</option>
                    <option value="package">Пакет</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="duration_minutes" class="form-label">Длительность (минуты)</label>
                <input type="number" name="duration_minutes" class="form-control" id="duration_minutes" placeholder="Минуты" >
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Цена</label>
                <input type="number" step="0.01" name="price" class="form-control" id="price" placeholder="Цена" >
            </div>
            <div class="mb-3">
                <label for="is_active" class="form-label">Активен</label>
                <select name="is_active" class="form-select">
                    <option value="1">Да</option>
                    <option value="0">Нет</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="sort_order" class="form-label">Порядок сортировки</label>
                <input type="number" name="sort_order" class="form-control" id="sort_order" placeholder="Порядок" >
            </div>

            <button type="submit" class="btn btn-dark mt-3">Создать</button>
            <a href="{{route('tariff.index')}}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
@endsection
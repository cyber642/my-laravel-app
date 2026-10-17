@extends('layouts.main')
@section('content')
    <div>
        <form action="{{route('place.store')}}" method="post">
            @csrf
            <div class="mb-3">
                <label for="number" class="form-label">Номер места</label>
                <input type="number" name="number" class="form-control" id="number" placeholder="Номер места" >
            </div>
            <div class="mb-3">
                <label for="zone" class="form-label">Зона</label>
                <select name="zone" id="status" class="form-select">
                    <option selected disabled>Выберите зону</option>
                    <option value="main">Main</option>
                    <option value="vip">Vip</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="cpu" class="form-label">Модель процессора</label>
                <input type="text" name="cpu" class="form-control" id="cpu" placeholder="CPU" >
            </div>
            <div class="mb-3">
                <label for="gpu" class="form-label">Модель видеокарты</label>
                <input type="text" name="gpu" class="form-control" id="gpu" placeholder="GPU" >
            </div>
            <div class="mb-3">
                <label for="ram_gb" class="form-label">Количество ОЗУ</label>
                <input type="number" name="ram_gb" class="form-control" id="ram_gb" placeholder="ОЗУ" >
            </div>
            <div class="mb-3">
                <label for="price_per_hour" class="form-label">Цена за час</label>
                <input type="number" name="price_per_hour" class="form-control" id="price_per_hour" placeholder="Цена" >
            </div>



            <button type="submit" class="btn btn-dark mt-3">Создать</button>
            <a href="{{route('place.index')}}" class="btn btn-dark mt-3">Назад</a>

        </form>
    </div>
@endsection


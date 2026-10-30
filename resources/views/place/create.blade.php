@extends('layouts.main')
@section('content')
    <div>
        <form action="{{route('place.store')}}" method="post">
            @csrf
            <div class="mb-3">
                <label for="number" class="form-label">Номер места</label>
                <input type="number" name="number" class="form-control @error('number') is-invalid @enderror" id="number" value="{{ old('number') }}" min="1" placeholder="Номер места">
                @error('number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="zone" class="form-label">Зона</label>
                <select name="zone" id="zone" class="form-select @error('zone') is-invalid @enderror">
                    <option value="" disabled {{ old('zone') ? '' : 'selected' }}>Выберите зону</option>
                    <option value="main" {{ old('zone') === 'main' ? 'selected' : '' }}>Main</option>
                    <option value="vip" {{ old('zone') === 'vip' ? 'selected' : '' }}>Vip</option>
                </select>
                @error('zone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="cpu" class="form-label">Модель процессора</label>
                <input type="text" name="cpu" class="form-control @error('cpu') is-invalid @enderror" id="cpu" value="{{ old('cpu') }}" placeholder="CPU">
                @error('cpu')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="gpu" class="form-label">Модель видеокарты</label>
                <input type="text" name="gpu" class="form-control @error('gpu') is-invalid @enderror" id="gpu" value="{{ old('gpu') }}" placeholder="GPU">
                @error('gpu')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="ram_gb" class="form-label">Количество ОЗУ</label>
                <input type="number" name="ram_gb" class="form-control @error('ram_gb') is-invalid @enderror" id="ram_gb" value="{{ old('ram_gb') }}" min="1" placeholder="ОЗУ">
                @error('ram_gb')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="price_per_hour" class="form-label">Цена за час</label>
                <input type="number" name="price_per_hour" class="form-control @error('price_per_hour') is-invalid @enderror" id="price_per_hour" value="{{ old('price_per_hour') }}" min="0" placeholder="Цена">
                @error('price_per_hour')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>



            <button type="submit" class="btn btn-dark mt-3">Создать</button>
            <a href="{{route('place.index')}}" class="btn btn-dark mt-3">Назад</a>

        </form>
    </div>
@endsection


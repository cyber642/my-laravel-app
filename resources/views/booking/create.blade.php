@extends('layouts.main')
@section('content')
    <div>
        <form action="{{ route('booking.store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="user_id" class="form-label">Пользователь</label>
                <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror">
                    <option value="">Выберите</option>
                    @foreach($users as $user)
                        <option
                            value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('user_id')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="tariff_id" class="form-label">Тариф</label>
                <select name="tariff_id" id="tariff_id" class="form-select @error('tariff_id') is-invalid @enderror">
                    <option value="">Выберите</option>
                    @foreach($tariffs as $tariff)
                        <option value="{{ $tariff->id }}" {{ old('tariff_id') == $tariff->id ? 'selected' : '' }}>
                            {{ $tariff->name }} — {{ $tariff->price }} ₽
                        </option>
                    @endforeach
                </select>
                @error('tariff_id')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="place_id" class="form-label">Место</label>
                <select name="place_id" id="place_id" class="form-select @error('place_id') is-invalid @enderror">
                    <option value="">Выберите</option>
                    @foreach($places as $place)
                        <option
                            value="{{ $place->id }}" {{ old('place_id') == $place->id ? 'selected' : '' }}>{{ $place->number }}</option>
                    @endforeach
                </select>
                @error('place_id')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="starts_at" class="form-label">Начало</label>
                <input type="datetime-local" name="starts_at" id="starts_at"
                       class="form-control @error('starts_at') is-invalid @enderror" value="{{ old('starts_at') }}">
                @error('starts_at')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="ends_at" class="form-label">Окончание</label>
                <input type="datetime-local" name="ends_at" id="ends_at"
                       class="form-control @error('ends_at') is-invalid @enderror" value="{{ old('ends_at') }}">
                @error('ends_at')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Статус</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="confirmed" {{ old('status', 'confirmed') === 'confirmed' ? 'selected' : '' }}>
                        Подтверждено
                    </option>
                    <option value="completed" {{ old('status', 'confirmed') === 'completed' ? 'selected' : '' }}>
                        Завершено
                    </option>
                    <option value="cancelled" {{ old('status', 'confirmed') === 'cancelled' ? 'selected' : '' }}>
                        Отменено
                    </option>
                </select>
                @error('status')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-dark mt-3">Создать</button>
            <a href="{{ route('booking.index') }}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
@endsection

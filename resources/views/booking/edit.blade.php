@extends('layouts.main')
@section('content')
    <div>
        <form action="{{ route('booking.update', $booking->id) }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="user_id" class="form-label">Пользователь</label>
                <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror">
                    <option value="">Выберите</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id', $booking->user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="place_id" class="form-label">Место</label>
                <select name="place_id" id="place_id" class="form-select @error('place_id') is-invalid @enderror">
                    <option value="">Выберите</option>
                    @foreach($places as $place)
                        <option value="{{ $place->id }}" {{ old('user_id', $booking->place_id) == $place->id ? 'selected' : '' }}>{{ $place->number }}</option>
                    @endforeach
                </select>
                @error('place_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="tariff_id" class="form-label">Тариф</label>
                <select name="tariff_id" id="tariff_id" class="form-select @error('tariff_id') is-invalid @enderror">
                    <option value="">Выберите</option>
                    @foreach($tariffs as $tariff)
                        <option value="{{ $tariff->id }}" {{ old('tariff_id', $booking->tariff_id) == $tariff->id ? 'selected' : '' }}>{{ $tariff->name }}</option>
                    @endforeach
                </select>
                @error('tariff_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="starts_at" class="form-label">Начало</label>
                <input type="datetime-local" name="starts_at" id="starts_at" class="form-control @error('starts_at') is-invalid @enderror" value="{{ old('starts_at', $booking->starts_at->format('Y-m-d\TH:i')) }}" min="{{ now()->format('Y-m-d\TH:i') }}">
                @error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="ends_at" class="form-label">Окончание</label>
                <input type="datetime-local" name="ends_at" id="ends_at" class="form-control @error('ends_at') is-invalid @enderror" value="{{ old('ends_at', $booking->ends_at->format('Y-m-d\TH:i')) }}">
                @error('ends_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Статус</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="confirmed" {{ old('status', $booking->status) === 'confirmed' ? 'selected' : '' }}>Подтверждено</option>
                    <option value="completed" {{ old('status', $booking->status) === 'completed' ? 'selected' : '' }}>Завершено</option>
                    <option value="cancelled" {{ old('status', $booking->status) === 'cancelled' ? 'selected' : '' }}>Отменено</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-dark mt-3">Изменить</button>
            <a href="{{ route('booking.index') }}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
@endsection

@extends('layouts.main')
@section('content')
    <div>
        <form action="{{route('place.update', $place->id)}}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="number" class="form-label">Номер места</label>
                <input type="number" name="number" class="form-control @error('number') is-invalid @enderror" id="number" value="{{ old('number', $place->number) }}" min="1">
                @error('number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="zone" class="form-label">Зона</label>
                <select name="zone" id="zone" class="form-select @error('zone') is-invalid @enderror">
                    <option value="main" {{ old('zone', $place->zone) === 'main' ? 'selected' : '' }}>Main</option>
                    <option value="vip" {{ old('zone', $place->zone) === 'vip' ? 'selected' : '' }}>Vip</option>
                </select>
                @error('zone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="cpu" class="form-label">Модель процессора</label>
                <input type="text" name="cpu" class="form-control @error('cpu') is-invalid @enderror" id="cpu" value="{{ old('cpu', $place->cpu) }}">
                @error('cpu')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="gpu" class="form-label">Модель видеокарты</label>
                <input type="text" name="gpu" class="form-control @error('gpu') is-invalid @enderror" id="gpu" value="{{ old('gpu', $place->gpu) }}">
                @error('gpu')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="ram_gb" class="form-label">Количество ОЗУ</label>
                <input type="number" name="ram_gb" class="form-control @error('ram_gb') is-invalid @enderror" id="ram_gb" value="{{ old('ram_gb', $place->ram_gb) }}" min="1">
                @error('ram_gb')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Статус</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="available" {{ old('status', $place->status) === 'available' ? 'selected' : '' }}>Доступно</option>
                    <option value="occupied" {{ old('status', $place->status) === 'occupied' ? 'selected' : '' }}>Занято</option>
                    <option value="maintenance" {{ old('status', $place->status) === 'maintenance' ? 'selected' : '' }}>На обслуживании</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Игры на этом месте</label>
                @foreach($games as $game)
                    <div class="form-check">
                        <input type="checkbox" name="game_ids[]" value="{{ $game->id }}" id="game_{{ $game->id }}"
                               class="form-check-input @error('game_ids') is-invalid @enderror"
                               {{ in_array($game->id, old('game_ids', $place->games->pluck('id')->toArray())) ? 'checked' : '' }}>
                        <label for="game_{{ $game->id }}" class="form-check-label">{{ $game->name }}</label>
                    </div>
                @endforeach
                @error('game_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-dark mt-3">Изменить</button>
            <a href="{{route('place.index')}}" class="btn btn-dark mt-3">Назад</a>

        </form>
    </div>
@endsection


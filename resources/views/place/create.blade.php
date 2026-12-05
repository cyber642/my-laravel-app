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
                    <option value="main" {{ old('zone') === 'main' ? 'selected' : '' }}>Основная</option>
                    <option value="vip" {{ old('zone') === 'vip' ? 'selected' : '' }}>VIP</option>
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
                <label class="form-label">Игры на этом месте</label>
                @foreach($games as $game)
                    <div class="form-check">
                        <input type="checkbox" name="game_ids[]" value="{{ $game->id }}" id="game_{{ $game->id }}"
                               class="form-check-input @error('game_ids') is-invalid @enderror"
                               {{ in_array($game->id, old('game_ids', [])) ? 'checked' : '' }}>
                        <label for="game_{{ $game->id }}" class="form-check-label">{{ $game->name }}</label>
                    </div>
                @endforeach
                @error('game_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-dark mt-3">Создать</button>
            <a href="{{route('place.index')}}" class="btn btn-dark mt-3">Назад</a>

        </form>
    </div>
@endsection


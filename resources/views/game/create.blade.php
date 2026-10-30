@extends('layouts.main')
@section('content')
    <div>
        <form action="{{ route('game.store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Название</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" value="{{ old('name') }}" placeholder="Название игры">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="genre" class="form-label">Жанр</label>
                <input type="text" name="genre" class="form-control @error('genre') is-invalid @enderror" id="genre" value="{{ old('genre') }}" placeholder="Жанр">
                @error('genre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Описание</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description" rows="4" placeholder="Описание">{{ old('description') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-dark mt-3">Создать</button>
            <a href="{{ route('game.index') }}" class="btn btn-dark mt-3">Назад</a>
        </form>
    </div>
@endsection

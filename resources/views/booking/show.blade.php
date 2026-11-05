@extends('layouts.main')
@section('content')
    <div>
        <div>Пользователь: {{ $booking->user->name }}</div>
        <div>Место: {{ $booking->place->number }}</div>
        <div>Начало: {{ $booking->starts_at->format('d.m.Y H:i') }}</div>
        <div>Окончание: {{ $booking->ends_at->format('d.m.Y H:i') }}</div>
        <div>Статус: {{ ['confirmed' => 'Подтверждено', 'completed' => 'Завершено', 'cancelled' => 'Отменено'][$booking->status] }}</div>
        <a href="{{ route('booking.index') }}" class="btn btn-dark">Назад</a>
        <a href="{{ route('booking.edit', $booking->id) }}" class="btn btn-dark">Изменить</a>
        <form action="{{ route('booking.delete', $booking->id) }}" method="post">
            @csrf
            @method('delete')
            <input type="submit" value="Удалить" class="btn btn-danger">
        </form>
    </div>
@endsection

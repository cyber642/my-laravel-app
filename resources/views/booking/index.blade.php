@extends('layouts.main')
@section('content')
    <div>
        <div><a href="{{ route('booking.create') }}" class="btn btn-dark">Создать бронирование</a></div>
        @foreach($bookings as $booking)
            <div><a href="{{ route('booking.show', $booking->id) }}">{{ $booking->user->name }} — место {{ $booking->place->number }} — {{ $booking->starts_at->format('d.m.Y H:i') }}</a></div>
        @endforeach
    </div>
@endsection

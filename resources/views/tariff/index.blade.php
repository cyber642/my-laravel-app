@extends('layouts.main')
@section('index')
    <div>
        <div><a href="{{route('tariff.create')}}" class="btn btn-dark">Создать тариф</a></div>
        @foreach($tariffs as $tariff)
            <div><a href="{{route('tariff.show', $tariff->id)}}">{{$tariff->name}} - {{$tariff->price}}₽</a></div>
        @endforeach
    </div>
@endsection

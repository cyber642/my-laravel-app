@extends('layouts.main')
@section('content')
    <div>
        <div><a href="{{route('place.create')}}" class="btn btn-dark">Создать место</a></div>
        @foreach($places as $place)
            <div><a href="{{route('place.show', $place->id)}}">{{$place->number}}. {{$place->zone}}</a></div>
        @endforeach

    </div>
@endsection


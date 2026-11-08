@extends('layouts.main')

@section('content')

    <div class="card bg-transparent border-0">
        <div class="card-body p-0">
            <div id="map-container" style="width: 100%; height: 500px; border-radius: 12px; overflow: hidden;"></div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript" charset="utf-8" async
            src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A16e223e2528c8a24cb90f1213408e9e9e64ab8841b98dc18d53d336e545b4ef5&width=100%25&height=500&lang=ru_RU&scroll=true&theme=dark">
    </script>
@endpush

@extends('layouts.app')

@section('title', 'Edit Weather Advisory')

@section('content')
    <div class="card"><h1>Edit weather advisory</h1><form method="POST" action="{{ route('weather.update', $weather) }}">@csrf @method('PUT') @include('weather._form', ['weather' => $weather])<button class="btn">Update Advisory</button> <a class="btn secondary" href="{{ route('weather.index') }}">Cancel</a></form></div>
@endsection

@extends('layouts.app')

@section('title', 'Add Weather Advisory')

@section('content')
    <div class="card"><h1>Add weather advisory</h1><form method="POST" action="{{ route('weather.store') }}">@csrf @include('weather._form')<button class="btn">Save Advisory</button> <a class="btn secondary" href="{{ route('weather.index') }}">Cancel</a></form></div>
@endsection

@extends('layouts.app')

@section('title', 'Add Pest Alert')

@section('content')
    <div class="card"><h1>Add pest alert</h1><form method="POST" action="{{ route('pests.store') }}">@csrf @include('pests._form')<button class="btn">Save Alert</button> <a class="btn secondary" href="{{ route('pests.index') }}">Cancel</a></form></div>
@endsection

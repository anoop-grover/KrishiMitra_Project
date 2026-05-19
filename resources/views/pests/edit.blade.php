@extends('layouts.app')

@section('title', 'Edit Pest Alert')

@section('content')
    <div class="card"><h1>Edit pest alert</h1><form method="POST" action="{{ route('pests.update', $pest) }}">@csrf @method('PUT') @include('pests._form', ['pest' => $pest])<button class="btn">Update Alert</button> <a class="btn secondary" href="{{ route('pests.index') }}">Cancel</a></form></div>
@endsection

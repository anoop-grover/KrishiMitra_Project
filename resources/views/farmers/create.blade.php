@extends('layouts.app')

@section('title', 'Register Farmer')

@section('content')
    <div class="card">
        <h1>Register farmer</h1>
        <form method="POST" action="{{ route('farmers.store') }}" enctype="multipart/form-data">
            @csrf
            @include('farmers._form')
            <button class="btn">Save Farmer</button>
            <a class="btn secondary" href="{{ route('farmers.index') }}">Cancel</a>
        </form>
    </div>
@endsection

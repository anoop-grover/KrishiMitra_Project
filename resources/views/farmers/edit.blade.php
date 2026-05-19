@extends('layouts.app')

@section('title', 'Edit Farmer')

@section('content')
    <div class="card">
        <h1>Edit farmer</h1>
        <form method="POST" action="{{ route('farmers.update', $farmer) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('farmers._form', ['farmer' => $farmer])
            <button class="btn">Update Farmer</button>
            <a class="btn secondary" href="{{ route('farmers.index') }}">Cancel</a>
        </form>
    </div>
@endsection

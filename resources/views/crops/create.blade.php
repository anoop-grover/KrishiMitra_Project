@extends('layouts.app')
@section('title','Create Crop')
@section('content')
<div class="card"><h1>Create crop</h1><form method="POST" action="{{ route('crops.store') }}" enctype="multipart/form-data">@csrf @include('crops._form')<button class="btn">Save Crop</button></form></div>
@endsection

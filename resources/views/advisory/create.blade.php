@extends('layouts.app')
@section('title','Create Advisory')
@section('content')
<div class="card"><h1>Create advisory</h1><form method="POST" action="{{ route('advisory.store') }}">@csrf @include('advisory._form')<button class="btn">Publish</button></form></div>
@endsection

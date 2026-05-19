@extends('layouts.app')
@section('title','Edit Advisory')
@section('content')
<div class="card"><h1>Edit advisory</h1><form method="POST" action="{{ route('advisory.update',$advisory) }}">@csrf @method('PUT') @include('advisory._form')<button class="btn">Update</button></form></div>
@endsection

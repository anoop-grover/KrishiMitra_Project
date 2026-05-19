@extends('layouts.app')
@section('title','Advisory')
@section('content')
<div class="card"><h1>{{ $advisory->title }}</h1><span class="badge {{ $advisory->priority }}">{{ $advisory->priority }}</span><p>{{ $advisory->message }}</p><h2>Action steps</h2><p>{{ $advisory->action_steps }}</p></div>
@endsection

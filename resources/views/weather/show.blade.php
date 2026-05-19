@extends('layouts.app')
@section('title','Weather Detail')
@section('content')
<div class="card"><h1>{{ $weather->district }} weather advisory</h1><span class="badge {{ $weather->warning_level }}">{{ $weather->warning_level }}</span><p>{{ $weather->message }}</p><p>{{ $weather->rainfall_mm }} mm rain, {{ $weather->temperature_c }} C, humidity {{ $weather->humidity }}%.</p></div>
@endsection

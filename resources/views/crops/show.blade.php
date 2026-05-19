@extends('layouts.app')
@section('title',$crop->name)
@section('content')
<div class="toolbar"><h1>{{ $crop->name }}</h1><a class="btn secondary" href="{{ route('crops.edit',$crop) }}">Edit</a></div>
<section class="grid grid-3"><div class="card"><h2>Crop details</h2><p>{{ $crop->description ?: 'No description added.' }}</p></div><div class="card"><h2>Climate</h2><p>{{ $crop->soil_type }} soil, {{ $crop->season }} season, {{ $crop->min_rainfall }}-{{ $crop->max_rainfall }} mm rain.</p></div><div class="card"><h2>Precautions</h2><p>{{ $crop->precautions }}</p></div></section>
@endsection

@extends('layouts.app')
@section('title','Crop Analytics')
@section('content')
<h1>Crop analytics</h1><section class="grid grid-4"><div class="card stat"><span>Crops</span><strong>{{ $stats['crops'] }}</strong></div><div class="card stat"><span>Advisories</span><strong>{{ $stats['advisories'] }}</strong></div><div class="card stat"><span>Weather</span><strong>{{ $stats['weather_warnings'] }}</strong></div><div class="card stat"><span>Pest reports</span><strong>{{ $stats['pest_reports'] }}</strong></div></section>
@endsection

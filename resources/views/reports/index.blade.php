@extends('layouts.app')
@section('title','Reports')
@section('content')
<h1>Reports</h1><section class="grid grid-3"><a class="card" href="{{ route('reports.crops') }}"><h2>Crop Report</h2><p>{{ $stats['crops'] }} crop records.</p></a><a class="card" href="{{ route('reports.weather') }}"><h2>Weather Report</h2><p>{{ $stats['weather_warnings'] }} advisories.</p></a><a class="card" href="{{ route('crops.analytics') }}"><h2>Analytics</h2><p>Summary charts and counters.</p></a></section>
@endsection

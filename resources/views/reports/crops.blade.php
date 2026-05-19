@extends('layouts.app')
@section('title','Crop Report')
@section('content')
<h1>Crop report</h1><div class="card"><p>Total crops: {{ $stats['crops'] }}</p><p>Total advisory requests: {{ $stats['advisories'] }}</p></div>
@endsection

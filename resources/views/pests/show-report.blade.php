@extends('layouts.app')
@section('title','Pest Report')
@section('content')
<div class="card"><h1>{{ $pestReport->pest_name }}</h1><span class="badge {{ $pestReport->severity }}">{{ $pestReport->severity }}</span><p>{{ $pestReport->symptoms }}</p><h2>Recommendation</h2><p>{{ $pestReport->recommendation }}</p></div>
@endsection

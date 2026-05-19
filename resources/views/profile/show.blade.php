@extends('layouts.app')
@section('title','Profile')
@section('content')
<div class="toolbar"><h1>Farmer profile</h1><a class="btn" href="{{ route('profile.edit') }}">Edit Profile</a></div><div class="card">@if($profile)<p><strong>{{ $profile->farmer_name }}</strong><br>{{ $profile->village }}, {{ $profile->district }}, {{ $profile->state }}</p><p>{{ $profile->land_area }} acres | {{ $profile->soil_type }} soil | {{ $profile->irrigation_source }}</p>@else<p>No profile completed yet.</p>@endif</div>
@endsection

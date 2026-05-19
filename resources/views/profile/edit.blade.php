@extends('layouts.app')
@section('title','Edit Profile')
@section('content')
<div class="card"><h1>Edit farmer profile</h1><form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">@csrf @method('PUT') @include('farmers._form',['farmer'=>$profile])<button class="btn">Save Profile</button></form></div>
@endsection

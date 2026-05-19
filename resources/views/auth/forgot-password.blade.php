@extends('layouts.app')
@section('title','Password Reset')
@section('content')
<div class="card"><h1>Password reset</h1><form method="POST" action="{{ route('password.email') }}">@csrf
<div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
<button class="btn">Send Reset Link</button></form></div>
@endsection

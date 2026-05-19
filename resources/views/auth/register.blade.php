@extends('layouts.app')
@section('title','Register')
@section('content')
<div class="card"><h1>Register</h1><form method="POST" action="{{ route('register.store') }}">@csrf
<div class="field"><label>Name</label><input name="name" value="{{ old('name') }}" required></div>
<div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
<div class="field"><label>Password</label><input type="password" name="password" required></div>
<div class="field"><label>Confirm password</label><input type="password" name="password_confirmation" required></div>
<button class="btn">Create Account</button></form></div>
@endsection

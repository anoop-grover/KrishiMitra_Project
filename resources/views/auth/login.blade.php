@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="card"><h1>Login</h1><form method="POST" action="{{ route('login.store') }}">@csrf
<div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
<div class="field"><label>Password</label><input type="password" name="password" required></div>
<label><input style="width:auto" type="checkbox" name="remember"> Remember me</label><br><br>
<button class="btn">Login</button> <a class="btn secondary" href="{{ route('password.request') }}">Forgot password</a></form></div>
@endsection

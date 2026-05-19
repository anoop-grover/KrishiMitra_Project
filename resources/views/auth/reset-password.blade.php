@extends('layouts.app')
@section('title','Reset Password')
@section('content')
<div class="card"><h1>Set new password</h1><form method="POST" action="{{ route('password.update') }}">@csrf
<input type="hidden" name="token" value="{{ $token }}">
<div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email', $email) }}" required></div>
<div class="field"><label>Password</label><input type="password" name="password" required></div>
<div class="field"><label>Confirm password</label><input type="password" name="password_confirmation" required></div>
<button class="btn">Reset Password</button></form></div>
@endsection

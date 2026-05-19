@extends('layouts.app')

@section('title', 'Farmer Support')

@section('content')
    <section class="grid grid-2">
        <div class="card">
            <h1>Farmer support desk</h1>
            <p>This form demonstrates request data retrieval, form validation, old input, sessions, redirection, and Laravel email workflow.</p>
            <form method="POST" action="{{ route('contact.store') }}">
                @csrf
                <div class="field"><label>Name</label><input name="name" value="{{ old('name') }}" required></div>
                <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
                <div class="field"><label>Message</label><textarea name="message" required>{{ old('message') }}</textarea></div>
                <button class="btn">Send Request</button>
            </form>
        </div>
        <div class="card">
            <h2>REST API samples</h2>
            <p><strong>GET</strong> /api/v1/crops</p>
            <p><strong>GET</strong> /api/v1/weather/Solapur</p>
            <p><strong>POST</strong> /api/v1/recommend with soil_type, season, rainfall_mm, temperature_c.</p>
        </div>
    </section>
@endsection

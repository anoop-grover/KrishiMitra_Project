@extends('layouts.app')

@section('title', 'KrishiMitra Dashboard')

@section('content')
    <section class="hero">
        <div>
            <span class="badge">Precision Guidance for Sustainable Agriculture</span>
            <h1>Crop advisory and farmer companion dashboard</h1>
            <p>Plan crops using soil, season, rainfall, temperature, local weather warnings, and pest risk. The project demonstrates MVC, routing, controllers, Blade, validation, sessions, migrations, seeders, Eloquent CRUD, uploads, email, and REST APIs.</p>
            <div class="actions">
                <a class="btn" href="{{ route('recommendations.index') }}">Generate Advisory</a>
                <a class="btn secondary" href="{{ route('farmers.create') }}">Register Farmer</a>
            </div>
        </div>
        <div class="hero-art" aria-label="Agriculture field"></div>
    </section>

    <section class="section grid grid-4">
        <div class="card stat"><span class="mini">Crop rules</span><strong>{{ $cropCount }}</strong></div>
        <div class="card stat"><span class="mini">Farmer profiles</span><strong>{{ $farmerCount }}</strong></div>
        <div class="card stat"><span class="mini">Weather advisories</span><strong>{{ $weatherCount }}</strong></div>
        <div class="card stat"><span class="mini">Pest alerts</span><strong>{{ $pestCount }}</strong></div>
        <div class="card stat"><span class="mini">Published advisories</span><strong>{{ $advisoryCount }}</strong></div>
        <div class="card stat"><span class="mini">Unread alerts</span><strong>{{ $alertCount }}</strong></div>
        <div class="card stat"><span class="mini">Pest reports</span><strong>{{ $pestReportCount }}</strong></div>
    </section>

    <section class="section grid grid-2">
        <div class="card">
            <h2>Latest weather warnings</h2>
            @forelse ($latestAdvisories as $advisory)
                <p><strong>{{ $advisory->district }}</strong> <span class="badge {{ $advisory->warning_level }}">{{ $advisory->warning_level }}</span><br>{{ $advisory->message }}</p>
            @empty
                <p>No weather advisory data yet.</p>
            @endforelse
        </div>
        <div class="card">
            <h2>Recent advisory requests</h2>
            @forelse ($recentRequests as $request)
                <p><strong>{{ $request->farmer_name }}</strong> from {{ $request->district }}<br>Recommended: {{ $request->recommendation['top_crop']['name'] ?? 'Pending' }}</p>
            @empty
                <p>No crop recommendation generated yet.</p>
            @endforelse
        </div>
    </section>
@endsection

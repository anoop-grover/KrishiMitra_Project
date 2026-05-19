@extends('layouts.app')

@section('title', 'Advisory Result')

@section('content')
    @php($top = $recommendation['top_crop'] ?? null)
    <div class="toolbar">
        <div>
            <h1>Advisory result for {{ $request->farmer_name }}</h1>
            <p>{{ $request->district }} | {{ $request->soil_type }} soil | {{ $request->season }} season</p>
        </div>
        <a class="btn secondary" href="{{ route('recommendations.index') }}">New Advisory</a>
    </div>

    <section class="grid grid-3">
        <div class="card">
            <h2>Best crop</h2>
            <div class="result-score">{{ $top['score'] ?? 0 }}%</div>
            <h3>{{ $top['name'] ?? 'No match' }}</h3>
            <p>{{ $top['sustainability_tip'] ?? 'Add more crop data for better matching.' }}</p>
        </div>
        <div class="card">
            <h2>Precautions</h2>
            <p>{{ $top['precautions'] ?? 'No precautions available.' }}</p>
        </div>
        <div class="card">
            <h2>Weather warning</h2>
            @if ($weather)
                <span class="badge {{ $weather->warning_level }}">{{ $weather->warning_level }}</span>
                <p>{{ $weather->message }}</p>
            @else
                <p>No district-specific weather warning was found.</p>
            @endif
        </div>
    </section>

    <section class="section grid grid-2">
        <div class="card">
            <h2>Alternative suggestions</h2>
            @foreach (($recommendation['alternatives'] ?? []) as $crop)
                <p><strong>{{ $crop['name'] }}</strong> | Score {{ $crop['score'] }}%<br>{{ $crop['sustainability_tip'] }}</p>
            @endforeach
        </div>
        <div class="card">
            <h2>Pest watch</h2>
            @forelse ($pests as $pest)
                <p><strong>{{ $pest->pest_name }}</strong> <span class="badge {{ $pest->risk_level }}">{{ $pest->risk_level }}</span><br>{{ $pest->prevention }} {{ $pest->organic_treatment }}</p>
            @empty
                <p>No pest alerts mapped to this crop.</p>
            @endforelse
        </div>
    </section>
@endsection

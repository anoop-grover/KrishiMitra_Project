@extends('layouts.app')

@section('title', 'Crop Advisory')

@section('content')
    <section class="grid grid-2">
        <div class="card">
            <h1>Generate crop advisory</h1>
            <p>Enter local conditions to receive crop suggestions, precautions, pest risks, and weather-linked guidance.</p>
            <form method="POST" action="{{ route('recommendations.store') }}">
                @csrf
                <div class="grid grid-2">
                    <div class="field"><label>Farmer name</label><input name="farmer_name" value="{{ old('farmer_name') }}" required></div>
                    <div class="field"><label>District</label><input name="district" value="{{ old('district') }}" required></div>
                    <div class="field"><label>Soil type</label><select name="soil_type">@foreach (['Clay','Loamy','Sandy','Black','Alluvial'] as $option)<option @selected(old('soil_type') === $option)>{{ $option }}</option>@endforeach</select></div>
                    <div class="field"><label>Season</label><select name="season">@foreach (['Kharif','Rabi','Zaid'] as $option)<option @selected(old('season') === $option)>{{ $option }}</option>@endforeach</select></div>
                    <div class="field"><label>Rainfall forecast mm</label><input type="number" name="rainfall_mm" value="{{ old('rainfall_mm') }}" required></div>
                    <div class="field"><label>Temperature C</label><input type="number" step="0.1" name="temperature_c" value="{{ old('temperature_c') }}" required></div>
                    <div class="field"><label>Land area acres</label><input type="number" step="0.1" name="land_area" value="{{ old('land_area') }}" required></div>
                </div>
                <button class="btn">Create Advisory</button>
            </form>
        </div>
        <div class="card">
            <h2>Crop knowledge base</h2>
            @foreach ($crops as $crop)
                <p><strong>{{ $crop->name }}</strong> <span class="badge">{{ $crop->season }}</span><br>{{ $crop->soil_type }} soil | {{ $crop->min_rainfall }}-{{ $crop->max_rainfall }} mm rainfall | {{ $crop->water_need }} water need</p>
            @endforeach
        </div>
    </section>
@endsection

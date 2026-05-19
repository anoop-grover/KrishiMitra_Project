@php
    $farmer = $farmer ?? null;
@endphp

<div class="grid grid-2">
    <div class="field">
        <label for="farmer_name">Farmer name</label>
        <input id="farmer_name" name="farmer_name" value="{{ old('farmer_name', $farmer->farmer_name ?? '') }}" required>
    </div>
    <div class="field">
        <label for="phone">Phone</label>
        <input id="phone" name="phone" value="{{ old('phone', $farmer->phone ?? '') }}" required>
    </div>
    <div class="field">
        <label for="village">Village</label>
        <input id="village" name="village" value="{{ old('village', $farmer->village ?? '') }}" required>
    </div>
    <div class="field">
        <label for="district">District</label>
        <input id="district" name="district" value="{{ old('district', $farmer->district ?? '') }}" required>
    </div>
    <div class="field">
        <label for="state">State</label>
        <input id="state" name="state" value="{{ old('state', $farmer->state ?? '') }}" required>
    </div>
    <div class="field">
        <label for="land_area">Land area in acres</label>
        <input id="land_area" type="number" step="0.1" name="land_area" value="{{ old('land_area', $farmer->land_area ?? '') }}" required>
    </div>
    <div class="field">
        <label for="soil_type">Soil type</label>
        <select id="soil_type" name="soil_type" required>
            @foreach (['Clay', 'Loamy', 'Sandy', 'Black', 'Alluvial'] as $option)
                <option value="{{ $option }}" @selected(old('soil_type', $farmer->soil_type ?? '') === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="irrigation_source">Irrigation source</label>
        <select id="irrigation_source" name="irrigation_source" required>
            @foreach (['Rainfed', 'Canal', 'Borewell', 'Drip', 'Sprinkler'] as $option)
                <option value="{{ $option }}" @selected(old('irrigation_source', $farmer->irrigation_source ?? '') === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="preferred_season">Preferred season</label>
        <select id="preferred_season" name="preferred_season" required>
            @foreach (['Kharif', 'Rabi', 'Zaid'] as $option)
                <option value="{{ $option }}" @selected(old('preferred_season', $farmer->preferred_season ?? '') === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="soil_report">Soil report upload</label>
        <input id="soil_report" type="file" name="soil_report">
    </div>
</div>

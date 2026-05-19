@php($weather = $weather ?? null)
<div class="grid grid-2">
    <div class="field"><label>District</label><input name="district" value="{{ old('district', $weather->district ?? '') }}" required></div>
    <div class="field"><label>Forecast date</label><input type="date" name="forecast_date" value="{{ old('forecast_date', $weather->forecast_date ?? '') }}" required></div>
    <div class="field"><label>Rainfall mm</label><input type="number" name="rainfall_mm" value="{{ old('rainfall_mm', $weather->rainfall_mm ?? '') }}" required></div>
    <div class="field"><label>Temperature C</label><input type="number" step="0.1" name="temperature_c" value="{{ old('temperature_c', $weather->temperature_c ?? '') }}" required></div>
    <div class="field"><label>Humidity %</label><input type="number" name="humidity" value="{{ old('humidity', $weather->humidity ?? '') }}" required></div>
    <div class="field"><label>Wind speed km/h</label><input type="number" step="0.1" name="wind_speed" value="{{ old('wind_speed', $weather->wind_speed ?? '') }}" required></div>
    <div class="field"><label>Warning level</label><select name="warning_level">@foreach (['Low','Moderate','High','Severe'] as $option)<option @selected(old('warning_level', $weather->warning_level ?? '') === $option)>{{ $option }}</option>@endforeach</select></div>
</div>
<div class="field"><label>Advisory message</label><textarea name="message" required>{{ old('message', $weather->message ?? '') }}</textarea></div>

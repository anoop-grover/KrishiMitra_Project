@php($pest = $pest ?? null)
<div class="grid grid-2">
    <div class="field"><label>Crop name</label><input name="crop_name" value="{{ old('crop_name', $pest->crop_name ?? '') }}" required></div>
    <div class="field"><label>Pest name</label><input name="pest_name" value="{{ old('pest_name', $pest->pest_name ?? '') }}" required></div>
    <div class="field"><label>Risk level</label><select name="risk_level">@foreach (['Low','Moderate','High','Severe'] as $option)<option @selected(old('risk_level', $pest->risk_level ?? '') === $option)>{{ $option }}</option>@endforeach</select></div>
</div>
<div class="field"><label>Symptoms</label><textarea name="symptoms" required>{{ old('symptoms', $pest->symptoms ?? '') }}</textarea></div>
<div class="field"><label>Prevention</label><textarea name="prevention" required>{{ old('prevention', $pest->prevention ?? '') }}</textarea></div>
<div class="field"><label>Organic treatment</label><textarea name="organic_treatment" required>{{ old('organic_treatment', $pest->organic_treatment ?? '') }}</textarea></div>

@php($crop = $crop ?? null)
<div class="grid grid-2">
<div class="field"><label>Name</label><input name="name" value="{{ old('name',$crop->name ?? '') }}" required></div>
<div class="field"><label>Season</label><select name="season">@foreach(['Kharif','Rabi','Zaid'] as $v)<option @selected(old('season',$crop->season ?? '')===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="field"><label>Soil type</label><select name="soil_type">@foreach(['Clay','Loamy','Sandy','Black','Alluvial'] as $v)<option @selected(old('soil_type',$crop->soil_type ?? '')===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="field"><label>Water need</label><select name="water_need">@foreach(['Low','Medium','High'] as $v)<option @selected(old('water_need',$crop->water_need ?? '')===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="field"><label>Min rainfall</label><input type="number" name="min_rainfall" value="{{ old('min_rainfall',$crop->min_rainfall ?? '') }}" required></div>
<div class="field"><label>Max rainfall</label><input type="number" name="max_rainfall" value="{{ old('max_rainfall',$crop->max_rainfall ?? '') }}" required></div>
<div class="field"><label>Min temp</label><input type="number" step="0.1" name="min_temperature" value="{{ old('min_temperature',$crop->min_temperature ?? '') }}" required></div>
<div class="field"><label>Max temp</label><input type="number" step="0.1" name="max_temperature" value="{{ old('max_temperature',$crop->max_temperature ?? '') }}" required></div>
<div class="field"><label>Expected yield</label><input type="number" step="0.1" name="expected_yield" value="{{ old('expected_yield',$crop->expected_yield ?? '') }}"></div>
<div class="field"><label>Crop image</label><input type="file" name="image"></div>
<div class="field"><label>Sowing month</label><input name="sowing_month" value="{{ old('sowing_month',$crop->sowing_month ?? '') }}"></div>
<div class="field"><label>Harvest month</label><input name="harvest_month" value="{{ old('harvest_month',$crop->harvest_month ?? '') }}"></div>
</div>
<div class="field"><label>Description</label><textarea name="description">{{ old('description',$crop->description ?? '') }}</textarea></div>
<div class="field"><label>Sustainability tip</label><textarea name="sustainability_tip" required>{{ old('sustainability_tip',$crop->sustainability_tip ?? '') }}</textarea></div>
<div class="field"><label>Precautions</label><textarea name="precautions" required>{{ old('precautions',$crop->precautions ?? '') }}</textarea></div>

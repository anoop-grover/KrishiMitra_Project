@extends('layouts.app')
@section('title','Pest Identification')
@section('content')
<section class="grid grid-2"><div class="card"><h1>Submit pest report</h1><form method="POST" action="{{ route('pests.reports.store') }}" enctype="multipart/form-data">@csrf
<div class="field"><label>Crop</label><select name="crop_id"><option value="">Unknown</option>@foreach($crops as $crop)<option value="{{ $crop->id }}">{{ $crop->name }}</option>@endforeach</select></div>
<div class="field"><label>Farmer name</label><input name="farmer_name" value="{{ old('farmer_name') }}" required></div>
<div class="field"><label>District</label><input name="district" value="{{ old('district') }}" required></div>
<div class="field"><label>Pest name</label><input name="pest_name" value="{{ old('pest_name') }}" required></div>
<div class="field"><label>Severity</label><select name="severity">@foreach(['Low','Moderate','High','Severe'] as $v)<option>{{ $v }}</option>@endforeach</select></div>
<div class="field"><label>Photo</label><input type="file" name="photo"></div>
<div class="field"><label>Symptoms</label><textarea name="symptoms" required>{{ old('symptoms') }}</textarea></div>
<button class="btn">Submit Report</button></form></div><div class="card"><h2>Identification workflow</h2><p>Report symptoms, crop, district and severity. The system stores a recommendation and routes it into reports.</p></div></section>
@endsection

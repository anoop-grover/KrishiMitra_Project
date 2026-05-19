@extends('layouts.app')
@section('title','Crops')
@section('content')
<div class="toolbar"><div><h1>Crops</h1><p>Full crop CRUD with details, recommendations, analytics and calendar.</p></div><a class="btn" href="{{ route('crops.create') }}">Create Crop</a></div>
<table><thead><tr><th>Crop</th><th>Season</th><th>Soil</th><th>Weather Range</th><th>Actions</th></tr></thead><tbody>
@forelse($crops as $crop)<tr><td><strong>{{ $crop->name }}</strong><br><span class="mini">{{ $crop->water_need }} water</span></td><td>{{ $crop->season }}</td><td>{{ $crop->soil_type }}</td><td>{{ $crop->min_rainfall }}-{{ $crop->max_rainfall }} mm<br>{{ $crop->min_temperature }}-{{ $crop->max_temperature }} C</td><td class="actions"><a class="btn secondary" href="{{ route('crops.show',$crop) }}">View</a><a class="btn secondary" href="{{ route('crops.edit',$crop) }}">Edit</a><form method="POST" action="{{ route('crops.destroy',$crop) }}">@csrf @method('DELETE')<button class="btn warning">Delete</button></form></td></tr>@empty<tr><td colspan="5">No crops found.</td></tr>@endforelse
</tbody></table>{{ $crops->links() }}
@endsection

@extends('layouts.app')
@section('title','Crop Calendar')
@section('content')
<h1>Crop calendar</h1><table><thead><tr><th>Crop</th><th>Season</th><th>Sowing</th><th>Harvest</th><th>Water</th></tr></thead><tbody>@foreach($calendar as $crop)<tr><td>{{ $crop->name }}</td><td>{{ $crop->season }}</td><td>{{ $crop->sowing_month }}</td><td>{{ $crop->harvest_month }}</td><td>{{ $crop->water_need }}</td></tr>@endforeach</tbody></table>
@endsection

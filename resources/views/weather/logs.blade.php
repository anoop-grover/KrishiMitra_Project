@extends('layouts.app')
@section('title','Weather Logs')
@section('content')
<h1>Weather logs</h1><table><thead><tr><th>District</th><th>Time</th><th>Condition</th><th>Values</th></tr></thead><tbody>@foreach($logs as $log)<tr><td>{{ $log->district }}</td><td>{{ $log->logged_at }}</td><td>{{ $log->condition }}</td><td>{{ $log->rainfall_mm }} mm, {{ $log->temperature_c }} C, {{ $log->humidity }}%</td></tr>@endforeach</tbody></table>{{ $logs->links() }}
@endsection

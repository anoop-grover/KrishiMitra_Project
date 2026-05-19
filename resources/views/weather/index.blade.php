@extends('layouts.app')

@section('title', 'Weather Advisories')

@section('content')
    <div class="toolbar"><div><h1>Weather advisories</h1><p>Met forecast based precautions and warnings.</p></div><a class="btn" href="{{ route('weather.create') }}">Add Advisory</a></div>
    <table>
        <thead><tr><th>District</th><th>Date</th><th>Forecast</th><th>Warning</th><th>Message</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse ($advisories as $advisory)
                <tr>
                    <td>{{ $advisory->district }}</td><td>{{ $advisory->forecast_date }}</td>
                    <td>{{ $advisory->rainfall_mm }} mm, {{ $advisory->temperature_c }} C<br><span class="mini">Humidity {{ $advisory->humidity }}%, wind {{ $advisory->wind_speed }} km/h</span></td>
                    <td><span class="badge {{ $advisory->warning_level }}">{{ $advisory->warning_level }}</span></td><td>{{ $advisory->message }}</td>
                    <td class="actions"><a class="btn secondary" href="{{ route('weather.edit', $advisory) }}">Edit</a><form method="POST" action="{{ route('weather.destroy', $advisory) }}">@csrf @method('DELETE')<button class="btn warning" onclick="return confirm('Delete advisory?')">Delete</button></form></td>
                </tr>
            @empty
                <tr><td colspan="6">No weather advisories found.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $advisories->links() }}
@endsection

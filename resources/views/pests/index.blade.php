@extends('layouts.app')

@section('title', 'Pest Alerts')

@section('content')
    <div class="toolbar"><div><h1>Pest alerts</h1><p>Potential pest attacks, symptoms, prevention, and organic treatment.</p></div><a class="btn" href="{{ route('pests.create') }}">Add Pest Alert</a></div>
    <table>
        <thead><tr><th>Crop</th><th>Pest</th><th>Risk</th><th>Symptoms</th><th>Prevention</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse ($alerts as $alert)
                <tr>
                    <td>{{ $alert->crop_name }}</td><td>{{ $alert->pest_name }}</td><td><span class="badge {{ $alert->risk_level }}">{{ $alert->risk_level }}</span></td><td>{{ $alert->symptoms }}</td><td>{{ $alert->prevention }}</td>
                    <td class="actions"><a class="btn secondary" href="{{ route('pests.edit', $alert) }}">Edit</a><form method="POST" action="{{ route('pests.destroy', $alert) }}">@csrf @method('DELETE')<button class="btn warning" onclick="return confirm('Delete pest alert?')">Delete</button></form></td>
                </tr>
            @empty
                <tr><td colspan="6">No pest alerts found.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $alerts->links() }}
@endsection

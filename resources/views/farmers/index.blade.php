@extends('layouts.app')

@section('title', 'Farmer Profiles')

@section('content')
    <div class="toolbar">
        <div>
            <h1>Farmer profiles</h1>
            <p>CRUD using controller actions, validation, uploaded files, sessions, and Eloquent ORM.</p>
        </div>
        <a class="btn" href="{{ route('farmers.create') }}">Add Farmer</a>
    </div>

    <table>
        <thead><tr><th>Name</th><th>Location</th><th>Land</th><th>Soil</th><th>Irrigation</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse ($farmers as $farmer)
                <tr>
                    <td><strong>{{ $farmer->farmer_name }}</strong><br><span class="mini">{{ $farmer->phone }}</span></td>
                    <td>{{ $farmer->village }}, {{ $farmer->district }}<br><span class="mini">{{ $farmer->state }}</span></td>
                    <td>{{ $farmer->land_area }} acres</td>
                    <td>{{ $farmer->soil_type }}</td>
                    <td>{{ $farmer->irrigation_source }}</td>
                    <td class="actions">
                        <a class="btn secondary" href="{{ route('farmers.edit', $farmer) }}">Edit</a>
                        <form method="POST" action="{{ route('farmers.destroy', $farmer) }}">
                            @csrf @method('DELETE')
                            <button class="btn warning" onclick="return confirm('Delete this farmer?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No farmer profiles available.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $farmers->links() }}
@endsection

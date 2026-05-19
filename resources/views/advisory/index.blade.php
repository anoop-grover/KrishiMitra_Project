@extends('layouts.app')
@section('title','Advisories')
@section('content')
<div class="toolbar"><h1>Advisories</h1><a class="btn" href="{{ route('advisory.create') }}">Create Advisory</a></div><table><thead><tr><th>Title</th><th>Category</th><th>Priority</th><th>Crop</th><th>Status</th><th>Actions</th></tr></thead><tbody>@foreach($advisories as $advisory)<tr><td>{{ $advisory->title }}</td><td>{{ $advisory->category }}</td><td><span class="badge {{ $advisory->priority }}">{{ $advisory->priority }}</span></td><td>{{ $advisory->crop->name ?? 'General' }}</td><td>{{ $advisory->status }}</td><td class="actions"><a class="btn secondary" href="{{ route('advisory.show',$advisory) }}">View</a><a class="btn secondary" href="{{ route('advisory.edit',$advisory) }}">Edit</a><form method="POST" action="{{ route('advisory.destroy',$advisory) }}">@csrf @method('DELETE')<button class="btn warning">Delete</button></form></td></tr>@endforeach</tbody></table>{{ $advisories->links() }}
@endsection

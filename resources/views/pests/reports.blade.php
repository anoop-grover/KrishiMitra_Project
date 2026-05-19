@extends('layouts.app')
@section('title','Pest Reports')
@section('content')
<div class="toolbar"><h1>Pest reports</h1><a class="btn" href="{{ route('pests.identify') }}">New Report</a></div><table><thead><tr><th>Farmer</th><th>Pest</th><th>District</th><th>Severity</th><th>Status</th><th></th></tr></thead><tbody>@foreach($reports as $report)<tr><td>{{ $report->farmer_name }}</td><td>{{ $report->pest_name }}</td><td>{{ $report->district }}</td><td><span class="badge {{ $report->severity }}">{{ $report->severity }}</span></td><td>{{ $report->status }}</td><td><a class="btn secondary" href="{{ route('pests.reports.show',$report) }}">View</a></td></tr>@endforeach</tbody></table>{{ $reports->links() }}
@endsection

@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Helpdesk SLA Report" module="Complaints" />

    <div class="panel-card panel-card-accent-warning">
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip">
                    <thead>
                        <tr>
                            <th>Ticket</th>
                            <th>Category</th>
                            <th>Assigned To</th>
                            <th>Assigned At</th>
                            <th>Status</th>
                            <th>Resolution Time (hrs)</th>
                            <th>SLA Limit (hrs)</th>
                            <th>SLA Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($complaints as $complaint)
                            <tr class="{{ $complaint->sla_breached ? 'table-danger' : '' }}">
                                <td>#{{ $complaint->id }} — {{ $complaint->title }}</td>
                                <td>{{ $complaint->category }}</td>
                                <td>{{ $complaint->assignedStaff->name ?? '-' }}</td>
                                <td>{{ $complaint->assigned_at?->format('d M Y, h:i A') ?? '-' }}</td>
                                <td>{{ $complaint->status }}</td>
                                <td>{{ $complaint->resolution_hours ?? '-' }}</td>
                                <td>{{ \App\Models\Complaint::slaHoursFor($complaint->category) }}</td>
                                <td>
                                    @if (!$complaint->assigned_at)
                                        <span class="badge-vip badge-vip-secondary">Not Assigned</span>
                                    @elseif ($complaint->sla_breached)
                                        <span class="badge-vip badge-vip-danger">Breached</span>
                                    @elseif ($complaint->status === 'Resolved')
                                        <span class="badge-vip badge-vip-success">Met</span>
                                    @else
                                        <span class="badge-vip badge-vip-warning">In Progress</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center">No complaints found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

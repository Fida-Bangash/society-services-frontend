@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Maintenance Staff" module="Dashboard" />

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="mini-stat mini-stat-light">
                <h4>{{ $assignedTickets->count() }}</h4>
                <small>Total Assigned</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mini-stat mini-stat-warning">
                <h4>{{ $assignedTickets->where('status', 'Pending')->count() + $assignedTickets->where('status', 'In Progress')->count() }}</h4>
                <small>Open Tickets</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mini-stat mini-stat-success">
                <h4>{{ $assignedTickets->where('status', 'Resolved')->count() }}</h4>
                <small>Resolved</small>
            </div>
        </div>
    </div>

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-header">
            <h5>Recently Assigned Tickets</h5>
            <a href="{{ route('staff.tickets.index') }}" class="btn-vip btn-vip-primary btn-vip-sm">View All My Tickets</a>
        </div>
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip mb-0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Assigned At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignedTickets->take(5) as $ticket)
                            <tr>
                                <td>{{ $ticket->title }}</td>
                                <td>{{ $ticket->category }}</td>
                                <td>
                                    <span class="badge-vip
                                        @class([
                                            'badge-vip-warning' => $ticket->status === 'Pending',
                                            'badge-vip-info' => $ticket->status === 'In Progress',
                                            'badge-vip-success' => $ticket->status === 'Resolved',
                                        ])">
                                        {{ $ticket->status }}
                                    </span>
                                </td>
                                <td>{{ $ticket->assigned_at?->format('d M, h:i A') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-4">No tickets assigned yet.</td></tr>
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

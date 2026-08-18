@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Maintenance Staff" module="My Tickets" />

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-header">
            <h5>Tickets Assigned to Me</h5>
        </div>
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip mb-0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Assigned At</th>
                            <th>Update Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                            <tr>
                                <td>{{ $ticket->title }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($ticket->description, 60) }}</td>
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
                                <td>
                                    <form method="POST" action="{{ route('staff.tickets.updateStatus', $ticket->id) }}" class="d-flex gap-1">
                                        @csrf
                                        <select name="status" class="form-control-vip" style="padding:.35rem .6rem;font-size:.78rem;">
                                            <option value="Pending" @selected($ticket->status === 'Pending')>Pending</option>
                                            <option value="In Progress" @selected($ticket->status === 'In Progress')>In Progress</option>
                                            <option value="Resolved" @selected($ticket->status === 'Resolved')>Resolved</option>
                                        </select>
                                        <button type="submit" class="btn-vip btn-vip-primary btn-vip-sm">Update</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-secondary py-4">No tickets assigned to you yet.</td></tr>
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

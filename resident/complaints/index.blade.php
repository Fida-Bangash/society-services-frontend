@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="My Complaints" module="Complaints" />

    <div class="panel-card panel-card-accent-warning">
        <div class="panel-card-header">
            <h3>Complaint History</h3>
            <a href="{{ route('resident.complaints.create') }}" class="btn-vip btn-vip-primary btn-vip-sm">
                <i class="fas fa-plus"></i> Raise New Complaint
            </a>
        </div>

        <div class="panel-card-body p-0">
            @if ($complaints->isEmpty())
                <p class="text-muted mb-0 p-4">You have not raised any complaints yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table-vip mb-0">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Flat</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Assigned Staff</th>
                                <th>Raised On</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($complaints as $complaint)
                                <tr>
                                    <td>
                                        {{ $complaint->title }}
                                        @if ($complaint->photos->isNotEmpty())
                                            <i class="fas fa-camera text-muted ms-1" title="{{ $complaint->photos->count() }} photo(s) attached"></i>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($complaint->flat)
                                            {{ $complaint->flat->block->name ?? 'Block' }} - {{ $complaint->flat->flat_no }}
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>{{ $complaint->category }}</td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'Pending'     => 'badge-vip-secondary',
                                                'In Progress' => 'badge-vip-warning',
                                                'Resolved'    => 'badge-vip-success',
                                            ];
                                        @endphp
                                        <span class="badge-vip {{ $statusColors[$complaint->status] ?? 'badge-vip-secondary' }}">
                                            {{ $complaint->status }}
                                        </span>
                                    </td>
                                    <td>{{ $complaint->assignedStaff->name ?? 'Not Assigned' }}</td>
                                    <td>{{ $complaint->created_at->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('resident.complaints.show', $complaint->id) }}" class="btn-vip btn-vip-primary btn-vip-sm">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

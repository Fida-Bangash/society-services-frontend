@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Complaint Details" module="Complaints" />

    <div class="panel-card panel-card-accent-warning">
        <div class="panel-card-header">
            <h3>{{ $complaint->title }}</h3>
        </div>
        <div class="panel-card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Flat:</strong> {{ $complaint->flat ? ($complaint->flat->block->name ?? 'Block') . ' - ' . $complaint->flat->flat_no : '—' }}</p>
                    <p><strong>Category:</strong> {{ $complaint->category }}</p>
                    <p>
                        <strong>Status:</strong>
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
                    </p>
                    <p class="mb-0"><strong>Raised On:</strong> {{ $complaint->created_at->format('d M Y, h:i A') }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Assigned Staff:</strong> {{ $complaint->assignedStaff->name ?? 'Not yet assigned' }}</p>
                    @if ($complaint->assigned_at)
                        <p><strong>Assigned On:</strong> {{ $complaint->assigned_at->format('d M Y, h:i A') }}</p>
                        <p class="mb-0">
                            <strong>SLA Status:</strong>
                            @if ($complaint->sla_breached)
                                <span class="badge-vip badge-vip-danger">Breached</span>
                            @elseif ($complaint->status === 'Resolved')
                                <span class="badge-vip badge-vip-success">Met</span>
                            @else
                                <span class="badge-vip badge-vip-warning">Within SLA ({{ \App\Models\Complaint::slaHoursFor($complaint->category) }} hrs limit)</span>
                            @endif
                            <span class="text-muted">— {{ $complaint->resolution_hours }} hrs elapsed</span>
                        </p>
                    @endif
                    @if ($complaint->resolved_at)
                        <p class="mb-0"><strong>Resolved On:</strong> {{ $complaint->resolved_at->format('d M Y, h:i A') }}</p>
                    @endif
                </div>
            </div>

            <hr>
            <p class="mb-1"><strong>Description:</strong></p>
            <p>{{ $complaint->description }}</p>

            @if ($complaint->photos->isNotEmpty())
                <hr>
                <p class="mb-2"><strong>Photos:</strong></p>
                <div class="d-flex flex-wrap">
                    @foreach ($complaint->photos as $photo)
                        <a href="{{ $photo->url }}" target="_blank" class="me-2 mb-2">
                            <img src="{{ $photo->url }}" alt="{{ $photo->original_name }}"
                                 style="width: 120px; height: 120px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0;">
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="panel-card-footer">
            <a href="{{ route('resident.complaints.index') }}" class="btn-vip btn-vip-secondary">
                <i class="fas fa-arrow-left"></i> Back to My Complaints
            </a>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

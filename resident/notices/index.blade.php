@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Notice Board" module="Notices" />

    <div class="mb-3 d-flex flex-wrap gap-2">
        <a href="{{ route('resident.notices.index') }}" class="btn-vip {{ !request('category') ? 'btn-vip-primary' : 'btn-vip-outline' }} btn-vip-sm">All</a>
        <a href="{{ route('resident.notices.index', ['category' => 'Announcement']) }}" class="btn-vip {{ request('category') == 'Announcement' ? 'btn-vip-primary' : 'btn-vip-outline' }} btn-vip-sm">Announcements</a>
        <a href="{{ route('resident.notices.index', ['category' => 'Event']) }}" class="btn-vip {{ request('category') == 'Event' ? 'btn-vip-primary' : 'btn-vip-outline' }} btn-vip-sm">Events</a>
        <a href="{{ route('resident.notices.index', ['category' => 'Guideline']) }}" class="btn-vip {{ request('category') == 'Guideline' ? 'btn-vip-primary' : 'btn-vip-outline' }} btn-vip-sm">Guidelines</a>
        <a href="{{ route('resident.notices.index', ['category' => 'Emergency']) }}" class="btn-vip {{ request('category') == 'Emergency' ? 'btn-vip-danger' : 'btn-vip-outline' }} btn-vip-sm">Emergency</a>
    </div>

    @forelse ($notices as $notice)
        <div class="panel-card {{ $notice->category === 'Emergency' ? 'panel-card-accent-danger' : 'panel-card-accent-info' }}">
            <div class="panel-card-header">
                <h3>
                    @if ($notice->category === 'Emergency')
                        <i class="fas fa-exclamation-triangle text-danger"></i>
                    @endif
                    {{ $notice->title }}
                </h3>
                <span class="badge-vip {{ $notice->category === 'Emergency' ? 'badge-vip-danger' : 'badge-vip-info' }}">{{ $notice->category }}</span>
            </div>
            <div class="panel-card-body">
                <p>{{ $notice->description }}</p>
                @if ($notice->event_date)
                    <p class="text-muted mb-0"><i class="fas fa-calendar"></i> {{ $notice->event_date->format('d M Y') }}</p>
                @endif
            </div>
            <div class="panel-card-footer">
                <span class="text-muted small">Posted by {{ $notice->creator->name ?? 'Admin' }} on {{ $notice->created_at->format('d M Y') }}</span>
            </div>
        </div>
    @empty
        <p class="text-muted">No notices at the moment.</p>
    @endforelse

    {{ $notices->links() }}
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

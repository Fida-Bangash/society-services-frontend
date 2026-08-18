@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Community Polls" module="Polls" />

    @forelse ($polls as $poll)
        <div class="panel-card panel-card-accent-primary">
            <div class="panel-card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1">{{ $poll->question }}</h5>
                    @if ($poll->closes_at)
                        <small class="text-muted">Closes {{ $poll->closes_at->format('d M Y') }}</small>
                    @endif
                    @if ($poll->isClosed())
                        <span class="badge-vip badge-vip-secondary ms-2">Closed</span>
                    @endif
                </div>
                <a href="{{ route('resident.polls.show', $poll->id) }}" class="btn-vip btn-vip-primary btn-vip-sm">
                    {{ $poll->hasUserVoted(auth()->id()) ? 'View Results' : 'Vote Now' }}
                </a>
            </div>
        </div>
    @empty
        <p class="text-muted">No active polls right now.</p>
    @endforelse

    {{ $polls->links() }}
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

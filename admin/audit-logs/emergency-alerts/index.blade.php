@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Emergency Alert Log" module="Security" />

    <div class="panel-card panel-card-accent-danger">
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Type</th>
                            <th>Message</th>
                            <th>Flat</th>
                            <th>Triggered By</th>
                            <th>Status</th>
                            <th>Triggered At</th>
                            <th>Resolved By</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($alerts as $alert)
                            <tr class="{{ $alert->status === 'active' ? 'table-danger' : '' }}">
                                <td>{{ $alert->id }}</td>
                                <td>{{ ucfirst($alert->type) }}</td>
                                <td>{{ $alert->message ?: '-' }}</td>
                                <td>{{ $alert->flat->flat_no ?? '-' }}</td>
                                <td>{{ $alert->triggeredBy->name ?? '-' }}</td>
                                <td>
                                    <span class="badge-vip {{ $alert->status === 'active' ? 'badge-vip-danger' : 'badge-vip-success' }}">
                                        {{ ucfirst($alert->status) }}
                                    </span>
                                </td>
                                <td>{{ $alert->created_at->format('d M Y, h:i A') }}</td>
                                <td>{{ $alert->resolvedBy->name ?? '-' }}</td>
                                <td>
                                    @if ($alert->status === 'active')
                                        <form action="{{ route('emergency-alerts.resolve', $alert->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-secondary btn-vip-sm">Mark Resolved</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-muted">No emergency alerts recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-3">
        {{ $alerts->links() }}
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

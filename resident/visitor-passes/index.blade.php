@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Visitor Pre-Approval &amp; Gate Passes" module="Gate Passes" />

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="mb-3">
        <a href="{{ route('resident.visitor-passes.create') }}" class="btn-vip btn-vip-primary btn-vip-sm">
            <i class="fas fa-qrcode"></i> New Gate Pass
        </a>
    </div>

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip mb-0">
                    <thead>
                        <tr>
                            <th>Visitor</th>
                            <th>Type</th>
                            <th>Valid From</th>
                            <th>Valid Until</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($passes as $pass)
                            <tr>
                                <td>{{ $pass->visitor_name }}</td>
                                <td>{{ ucfirst($pass->visitor_type) }}</td>
                                <td>{{ $pass->valid_from->format('d M Y, h:i A') }}</td>
                                <td>{{ $pass->valid_until->format('d M Y, h:i A') }}</td>
                                <td>
                                    <span class="badge-vip {{ match($pass->status) {
                                        'approved' => 'badge-vip-info',
                                        'checked_in' => 'badge-vip-success',
                                        'checked_out' => 'badge-vip-secondary',
                                        'cancelled' => 'badge-vip-danger',
                                        default => 'badge-vip-warning',
                                    } }}">
                                        {{ ucfirst(str_replace('_', ' ', $pass->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('resident.visitor-passes.show', $pass->id) }}" class="btn-vip btn-vip-outline btn-vip-sm">View QR</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-muted">No gate passes created yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $passes->links() }}
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

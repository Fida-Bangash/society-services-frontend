@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Gate Pass" module="Gate Passes" />

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-body text-center">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ $pass->code }}"
                 alt="Gate pass QR code" class="mb-3" style="border-radius:12px;">

            <h4 class="fw-bold">{{ $pass->code }}</h4>
            <p class="text-secondary">Show this QR (or the code above) to security at the gate.</p>

            <table class="table-vip text-start mt-3">
                <tr><th>Visitor</th><td>{{ $pass->visitor_name }} ({{ ucfirst($pass->visitor_type) }})</td></tr>
                <tr><th>Contact</th><td>{{ $pass->visitor_contact ?? '-' }}</td></tr>
                <tr><th>Flat</th><td>{{ $pass->flat->flat_no }}</td></tr>
                <tr><th>Valid From</th><td>{{ $pass->valid_from->format('d M Y, h:i A') }}</td></tr>
                <tr><th>Valid Until</th><td>{{ $pass->valid_until->format('d M Y, h:i A') }}</td></tr>
                <tr><th>Status</th><td>{{ ucfirst(str_replace('_', ' ', $pass->status)) }}</td></tr>
            </table>

            @if ($pass->status === 'approved')
                <form action="{{ route('resident.visitor-passes.cancel', $pass->id) }}" method="POST">
                    @csrf @method('PUT')
                    <button class="btn-vip btn-vip-outline btn-vip-sm">Cancel Pass</button>
                </form>
            @endif
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

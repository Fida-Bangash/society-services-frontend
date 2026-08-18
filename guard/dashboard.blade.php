@extends('layouts.guard-app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Security Dashboard" module="Dashboard" />

    <div class="panel-card panel-card-accent-info">
        <div class="panel-card-body">
            <p class="mb-1">Welcome, <strong>{{ auth()->user()->name }}</strong> (Security Guard).</p>
            <p class="mb-0 text-secondary">Log visitor entries/exits and manage gate passes here.</p>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
        <div class="col">
            <a href="{{ route('guard.visitor-passes.verify') }}" class="quick-action-btn">
                <span class="quick-action-icon quick-action-icon-primary">
                    <i class="fas fa-qrcode"></i>
                </span>
                <span class="quick-action-label">Verify Gate Pass</span>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('guard.visitor-logs.index') }}" class="quick-action-btn">
                <span class="quick-action-icon quick-action-icon-info">
                    <i class="fas fa-user-friends"></i>
                </span>
                <span class="quick-action-label">Visitor Log</span>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('guard.staff-logs.index') }}" class="quick-action-btn">
                <span class="quick-action-icon quick-action-icon-success">
                    <i class="fas fa-hard-hat"></i>
                </span>
                <span class="quick-action-label">Staff Log</span>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('guard.visitor-passes.alerts') }}" class="quick-action-btn">
                <span class="quick-action-icon quick-action-icon-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <span class="quick-action-label">Overstay &amp; Delivery Alerts</span>
            </a>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection
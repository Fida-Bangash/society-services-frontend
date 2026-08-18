@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Resident Dashboard" module="Dashboard" />

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-body">
            <p class="mb-1">Welcome, <strong>{{ auth()->user()->name }}</strong> (Resident / Homeowner).</p>
            <p class="mb-0 text-secondary">You have <strong>{{ $flats->count() }}</strong> flat(s) linked to your account.</p>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-4 g-3">
        <div class="col">
            <a href="{{ route('resident.profile.edit') }}" class="quick-action-btn">
                <span class="quick-action-icon quick-action-icon-primary">
                    <i class="fas fa-user-circle"></i>
                </span>
                <span class="quick-action-label">My Profile</span>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('resident.flats.index') }}" class="quick-action-btn">
                <span class="quick-action-icon quick-action-icon-info">
                    <i class="fas fa-building"></i>
                </span>
                <span class="quick-action-label">My Flats</span>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('resident.complaints.index') }}" class="quick-action-btn">
                <span class="quick-action-icon quick-action-icon-warning">
                    <i class="fas fa-exclamation-circle"></i>
                </span>
                <span class="quick-action-label">Complaints</span>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('resident.bills.index') }}" class="quick-action-btn">
                <span class="quick-action-icon quick-action-icon-success">
                    <i class="fas fa-file-invoice-dollar"></i>
                </span>
                <span class="quick-action-label">My Bills</span>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('resident.visitor-passes.index') }}" class="quick-action-btn">
                <span class="quick-action-icon quick-action-icon-info">
                    <i class="fas fa-qrcode"></i>
                </span>
                <span class="quick-action-label">Visitor Pass</span>
            </a>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection
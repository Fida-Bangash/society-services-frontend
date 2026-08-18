@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Flat Details" module="Flat Information" />

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-header">
            <h3>Flat #{{ $flat->flat_no }}</h3>
        </div>
        <div class="panel-card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Society:</strong> {{ $flat->society->name ?? 'N/A' }}</p>
                    <p><strong>Block:</strong> {{ $flat->block->name ?? 'N/A' }}</p>
                    <p><strong>Plot:</strong> {{ $flat->plot->name ?? 'N/A' }}</p>
                    <p class="mb-0"><strong>Flat No:</strong> {{ $flat->flat_no }}</p>
                </div>
                <div class="col-md-6">
                    @php
                        $types = [1 => 'Self Occupied', 2 => 'Rented', 3 => 'Locked', 4 => 'Unsold', 5 => 'Ceiled'];
                    @endphp
                    <p><strong>Property Type:</strong> {{ $types[$flat->property_type] ?? 'N/A' }}</p>
                    <p><strong>Owner Contact:</strong> {{ $flat->mobile_no ?? 'N/A' }}</p>

                    @if ($flat->property_type == 2)
                        <p><strong>Tenant Name:</strong> {{ $flat->tenant_name ?? 'N/A' }}</p>
                        <p><strong>Tenant Contact:</strong> {{ $flat->tenant_contact ?? 'N/A' }}</p>
                    @endif

                    <p class="mb-0">
                        <strong>Status:</strong>
                        <span class="badge-vip {{ $flat->status == 1 ? 'badge-vip-success' : 'badge-vip-secondary' }}">
                            {{ $flat->status == 1 ? 'Enabled' : 'Disabled' }}
                        </span>
                    </p>
                </div>
            </div>

            @if ($flat->description)
                <hr>
                <p class="mb-1"><strong>Description:</strong></p>
                <p class="mb-0">{{ $flat->description }}</p>
            @endif
        </div>
        <div class="panel-card-footer">
            <a href="{{ route('resident.flats.index') }}" class="btn-vip btn-vip-secondary">
                <i class="fas fa-arrow-left"></i> Back to My Flats
            </a>
            <a href="{{ route('resident.family.index', $flat->id) }}" class="btn-vip btn-vip-info">
                <i class="fas fa-users"></i> Manage Family / Tenant Members
            </a>
            <a href="{{ route('resident.vehicles.index', $flat->id) }}" class="btn-vip btn-vip-secondary">
                <i class="fas fa-car"></i> Manage Vehicles
            </a>
            <a href="{{ route('resident.emergency-contacts.index', $flat->id) }}" class="btn-vip btn-vip-danger">
                <i class="fas fa-phone-alt"></i> Manage Emergency Contacts
            </a>
            <a href="{{ route('resident.bills.index', ['flat_id' => $flat->id]) }}" class="btn-vip btn-vip-success">
                <i class="fas fa-file-invoice-dollar"></i> View Maintenance Bills
            </a>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

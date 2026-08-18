@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Resident & Flat Management" module="Occupancy Status Map" />

    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="mini-stat mini-stat-light">
                <h4>{{ $summary['total'] }}</h4>
                <small>Total Flats</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mini-stat mini-stat-secondary">
                <h4>{{ $summary['vacant'] }}</h4>
                <small>Vacant</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mini-stat mini-stat-success">
                <h4>{{ $summary['owner_occupied'] }}</h4>
                <small>Owner Occupied</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mini-stat mini-stat-warning">
                <h4>{{ $summary['tenant_occupied'] }}</h4>
                <small>Tenant Occupied</small>
            </div>
        </div>
    </div>

    @foreach ($flatsByBlock as $blockName => $flats)
        <div class="panel-card panel-card-accent-primary">
            <div class="panel-card-header">
                <h5>Block: {{ $blockName }}</h5>
            </div>
            <div class="panel-card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($flats as $flat)
                        @php
                            $colorClass = match($flat->occupancy_status) {
                                'owner_occupied' => 'mini-stat-success',
                                'tenant_occupied' => 'mini-stat-warning',
                                default => 'mini-stat-secondary',
                            };
                        @endphp
                        <div class="occupancy-tile {{ $colorClass }}">
                            <div class="fw-bold">Flat {{ $flat->flat_no }}</div>
                            <div class="small mb-1">{{ $flat->occupancy_label }}</div>
                            <form method="POST" action="{{ route('admin.occupancy.update', $flat->id) }}">
                                @csrf @method('PUT')
                                <select name="occupancy_status" class="form-control form-control-sm" onchange="this.form.submit()">
                                    @foreach (\App\Models\Flat::occupancyLabels() as $value => $label)
                                        <option value="{{ $value }}" {{ $flat->occupancy_status == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

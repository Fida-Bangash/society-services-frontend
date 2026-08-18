@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Registered Vehicles" module="Flat #{{ $flat->flat_no }}" />

    <div class="panel-card panel-card-accent-secondary">
        <div class="panel-card-header">
            <h3>Vehicles for Flat #{{ $flat->flat_no }}</h3>
            <a href="{{ route('resident.vehicles.create', $flat->id) }}" class="btn-vip btn-vip-primary btn-vip-sm">
                <i class="fas fa-plus"></i> Add Vehicle
            </a>
        </div>

        <div class="panel-card-body p-0">
            @if ($vehicles->isEmpty())
                <p class="text-muted mb-0 p-4">No vehicles have been registered yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table-vip mb-0">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Make / Model</th>
                                <th>Color</th>
                                <th>Registration No.</th>
                                <th>Parking Slot</th>
                                <th style="width: 160px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vehicles as $vehicle)
                                <tr>
                                    <td>{{ $vehicle->type }}</td>
                                    <td>{{ trim(($vehicle->make ?? '') . ' ' . ($vehicle->model ?? '')) ?: 'N/A' }}</td>
                                    <td>{{ $vehicle->color ?? 'N/A' }}</td>
                                    <td>{{ $vehicle->registration_no }}</td>
                                    <td>{{ $vehicle->parking_slot ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('resident.vehicles.edit', [$flat->id, $vehicle->id]) }}" class="btn-vip btn-vip-warning btn-vip-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('resident.vehicles.destroy', [$flat->id, $vehicle->id]) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Remove this vehicle?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-vip btn-vip-danger btn-vip-sm">
                                                <i class="fas fa-trash"></i> Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="panel-card-footer">
            <a href="{{ route('resident.flats.show', $flat->id) }}" class="btn-vip btn-vip-secondary">
                <i class="fas fa-arrow-left"></i> Back to Flat Details
            </a>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

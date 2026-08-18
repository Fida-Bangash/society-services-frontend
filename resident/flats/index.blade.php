@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="My Flats" module="Flat Information" />

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-body p-0">
            @if ($flats->isEmpty())
                <p class="text-muted mb-0 p-4">No flats are linked to your account yet. Please contact the society admin.</p>
            @else
                <div class="table-responsive">
                    <table class="table-vip mb-0">
                        <thead>
                            <tr>
                                <th>Flat No.</th>
                                <th>Society</th>
                                <th>Block</th>
                                <th>Plot</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($flats as $flat)
                                <tr>
                                    <td>{{ $flat->flat_no }}</td>
                                    <td>{{ $flat->society->name ?? 'N/A' }}</td>
                                    <td>{{ $flat->block->name ?? 'N/A' }}</td>
                                    <td>{{ $flat->plot->name ?? 'N/A' }}</td>
                                    <td>
                                        @php
                                            $types = [1 => 'Self Occupied', 2 => 'Rented', 3 => 'Locked', 4 => 'Unsold', 5 => 'Ceiled'];
                                        @endphp
                                        {{ $types[$flat->property_type] ?? 'N/A' }}
                                    </td>
                                    <td>
                                        <span class="badge-vip {{ $flat->status == 1 ? 'badge-vip-success' : 'badge-vip-secondary' }}">
                                            {{ $flat->status == 1 ? 'Enabled' : 'Disabled' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('resident.flats.show', $flat->id) }}" class="btn-vip btn-vip-primary btn-vip-sm">
                                            <i class="fas fa-eye"></i> View Details
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Amenity Management" module="Amenities" />

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-header">
            <h3>All Amenities</h3>
            <a href="{{ route('admin.amenities.create') }}" class="btn-vip btn-vip-primary btn-vip-sm">
                <i class="fas fa-plus"></i> New Amenity
            </a>
        </div>
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip">
                    <thead>
                        <tr><th>Name</th><th>Capacity</th><th>Hours</th><th>Total Bookings</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($amenities as $amenity)
                            <tr>
                                <td>{{ $amenity->name }}</td>
                                <td>{{ $amenity->capacity }}</td>
                                <td>{{ \Carbon\Carbon::parse($amenity->opens_at)->format('h:i A') }} - {{ \Carbon\Carbon::parse($amenity->closes_at)->format('h:i A') }}</td>
                                <td><a href="{{ route('admin.amenities.bookings', $amenity->id) }}" class="fw-semibold">{{ $amenity->bookings_count }}</a></td>
                                <td>
                                    <span class="badge-vip {{ $amenity->is_active ? 'badge-vip-success' : 'badge-vip-secondary' }}">
                                        {{ $amenity->is_active ? 'Active' : 'Disabled' }}
                                    </span>
                                </td>
                                <td>
                                    @if ($amenity->is_active)
                                        <form action="{{ route('admin.amenities.disable', $amenity) }}" method="POST" class="d-inline">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-danger btn-vip-sm">Disable</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $amenities->links() }}
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

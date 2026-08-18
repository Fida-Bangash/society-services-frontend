@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Facility &amp; Amenity Booking" module="Amenities" />

    <div class="mb-3">
        <a href="{{ route('resident.amenities.my-bookings') }}" class="btn-vip btn-vip-outline btn-vip-sm">
            <i class="fas fa-list"></i> My Bookings
        </a>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-3">
        @forelse ($amenities as $amenity)
            <div class="col">
                <div class="panel-card panel-card-accent-primary h-100">
                    <div class="panel-card-body">
                        <h5 class="fw-bold mb-1">{{ $amenity->name }}</h5>
                        <p class="text-secondary small mb-2">{{ $amenity->description }}</p>
                        <p class="mb-1"><small>Capacity: {{ $amenity->capacity }} / slot</small></p>
                        <p class="mb-3"><small>{{ \Carbon\Carbon::parse($amenity->opens_at)->format('h:i A') }} - {{ \Carbon\Carbon::parse($amenity->closes_at)->format('h:i A') }}</small></p>
                        <a href="{{ route('resident.amenities.show', $amenity->id) }}" class="btn-vip btn-vip-primary btn-vip-sm">Check Availability</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted">No amenities available right now.</p>
            </div>
        @endforelse
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

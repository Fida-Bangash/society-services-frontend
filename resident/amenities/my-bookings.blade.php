@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="My Bookings" module="Amenities" />

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="panel-card panel-card-accent-info">
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip mb-0">
                    <thead>
                        <tr><th>Amenity</th><th>Date</th><th>Time</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>{{ $booking->amenity->name }}</td>
                                <td>{{ $booking->booking_date->format('d M Y') }}</td>
                                <td>{{ $booking->start_time->format('h:i A') }} - {{ $booking->end_time->format('h:i A') }}</td>
                                <td>
                                    <form action="{{ route('resident.amenities.cancel', $booking->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <button class="btn-vip btn-vip-danger btn-vip-sm">Cancel</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted">No bookings yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

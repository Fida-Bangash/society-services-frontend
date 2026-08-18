@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="{{ $amenity->name }} — Bookings" module="Amenities" />

    <div class="panel-card panel-card-accent-info">
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip">
                    <thead>
                        <tr><th>Resident</th><th>Date</th><th>Time</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>{{ $booking->user->name }}</td>
                                <td>{{ $booking->booking_date->format('d M Y') }}</td>
                                <td>{{ $booking->start_time->format('h:i A') }} - {{ $booking->end_time->format('h:i A') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">No bookings yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $bookings->links() }}
            </div>
        </div>
        <div class="panel-card-footer">
            <a href="{{ route('admin.amenities.index') }}" class="btn-vip btn-vip-secondary"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

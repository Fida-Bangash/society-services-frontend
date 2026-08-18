@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="{{ $amenity->name }}" module="Amenities" />

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-body">
            <form method="GET" class="d-flex align-items-center gap-2 mb-3">
                <label class="form-label-vip mb-0">Select date:</label>
                <input type="date" name="date" value="{{ $date }}" min="{{ now()->toDateString() }}"
                       class="form-control-vip" style="max-width:200px;" onchange="this.form.submit()">
            </form>

            <div class="row row-cols-2 row-cols-md-4 g-3">
                @foreach ($slots as $slot)
                    <div class="col">
                        <div class="mini-stat {{ $slot['available'] <= 0 ? 'mini-stat-secondary' : 'mini-stat-light' }}">
                            <p class="mb-1 fw-bold" style="font-size:.9rem;">{{ $slot['start'] }} - {{ $slot['end'] }}</p>
                            @if ($slot['available'] > 0)
                                <p class="text-success mb-2"><small>{{ $slot['available'] }} slot(s) open</small></p>
                                <form action="{{ route('resident.amenities.book', $amenity->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="booking_date" value="{{ $date }}">
                                    <input type="hidden" name="start_time" value="{{ $slot['start'] }}">
                                    <input type="hidden" name="end_time" value="{{ $slot['end'] }}">
                                    <button class="btn-vip btn-vip-primary btn-vip-sm">Book</button>
                                </form>
                            @else
                                <p class="mb-0"><small>Fully booked</small></p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="panel-card-footer">
            <a href="{{ route('resident.amenities.index') }}" class="btn-vip btn-vip-secondary"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

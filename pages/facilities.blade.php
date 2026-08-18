@extends('layouts.landing')

@section('title', $heroTitle)

@push('styles')
<style>
    .facility-meta {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin: .9rem 0;
    }

    .facility-meta span {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        background: var(--landing-soft);
        border: 1px solid var(--landing-border);
        border-radius: 999px;
        padding: .3rem .7rem;
        font-size: .76rem;
        font-weight: 600;
        color: #475569;
    }

    .badge-vip {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .3rem .7rem;
        border-radius: 999px;
        font-size: .74rem;
        font-weight: 700;
    }

    .badge-vip-success {
        background: rgba(22, 163, 74, .12);
        color: #16a34a;
    }

    .badge-vip-warning {
        background: rgba(217, 119, 6, .12);
        color: #d97706;
    }
</style>
@endpush

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="section-kicker text-white-50">{{ $heroKicker }}</div>
        <h1>{{ $heroTitle }}</h1>
        <p>{{ $heroText }}</p>
    </div>
</section>
<section class="section section-soft">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">{{ $sectionKicker }}</div>
            <h2 class="section-title">{{ $sectionTitle }}</h2>
            <p class="section-text">{{ $sectionText }}</p>
        </div>
        <div class="row g-4">
            @forelse($amenities as $amenity)
            <div class="col-md-6 col-lg-4">
                <div class="vip-card">
                    <div class="vip-card-accent"></div>
                    <div class="vip-card-body">
                        <div class="icon-box"><i class="fas {{ $amenity->display_icon }}"></i></div>
                        <h3 class="card-title-vip">{{ $amenity->name }}</h3>
                        <p class="card-text-vip">{{ $amenity->description ?? 'Community amenity available through the SmartSociety booking system, including rules for usage, cleanliness and shared access.' }}</p>
                        <div class="facility-meta">
                            <span><i class="fas fa-clock"></i>{{ $amenity->timings_label }}</span>
                            <span><i class="fas fa-users"></i>{{ $amenity->capacity_label }}</span>
                        </div>
                        <div class="mt-2 mb-3">
                            @if($amenity->is_available)
                            <span class="badge-vip badge-vip-success"><i class="fas fa-check-circle"></i>Available Today</span>
                            @else
                            <span class="badge-vip badge-vip-warning"><i class="fas fa-clock"></i>Currently Booked</span>
                            @endif
                        </div>
                        <a href="{{ url('/login') }}" class="landing-btn landing-btn-primary"><i class="fas fa-calendar-check"></i>Book Now</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="vip-card">
                    <div class="vip-card-body text-center py-5">
                        <div class="icon-box mx-auto"><i class="fas fa-building-circle-xmark"></i></div>
                        <h3 class="card-title-vip">{{ $emptyTitle }}</h3>
                        <p class="card-text-vip">{{ $emptyText }}</p>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="row g-4">
            @foreach($processSteps as $step)
            <div class="col-lg-4">
                <div class="vip-card">
                    <div class="vip-card-body">
                        <div class="icon-box {{ $step['color'] ?? '' }}"><i class="fas {{ $step['icon'] ?? 'fa-check' }}"></i></div>
                        <h3 class="card-title-vip">{{ $step['title'] }}</h3>
                        <p class="card-text-vip">{{ $step['text'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

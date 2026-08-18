@extends('layouts.landing')

@section('title', 'Services & Features')

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="section-kicker text-white-50">{{ $settings['services_hero_kicker'] ?? 'Smart services' }}</div>
        <h1>{{ $settings['services_hero_title'] ?? 'Services & Features' }}</h1>
        <p>{{ $settings['services_hero_text'] ?? 'Explore the core services defined for residents, security personnel,
            administrators and maintenance staff.' }}</p>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">{{ $settings['services_resident_kicker'] ?? 'Resident services' }}</div>
            <h2 class="section-title">{{ $settings['services_resident_title'] ?? 'Everyday services for residents' }}
            </h2>
            <p class="section-text">{{ $settings['services_resident_text'] ?? 'The SRS covers profiles, bills, visitor
                passes, complaints, amenities, notices and community polling.' }}</p>
        </div>
        <div class="row g-4">
            @foreach($residentServices ?? [] as $s)
            <div class="col-md-6 col-lg-4">
                <div class="vip-card">
                    <div class="vip-card-accent"></div>
                    <div class="vip-card-body">
                        <div class="icon-box"><i class="fas {{ $s['icon'] ?? 'fa-check' }}"></i></div>
                        <h3 class="card-title-vip">{{ $s['title'] ?? '' }}</h3>
                        <p class="card-text-vip">{{ $s['text'] ?? '' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">{{ $settings['services_security_kicker'] ?? 'Security' }}</div>
            <h2 class="section-title">{{ $settings['services_security_title'] ?? 'Gate management and visitor security'
                }}</h2>
        </div>
        <div class="row g-4">
            @foreach($securityServices ?? [] as $s)
            <div class="col-md-4">
                <div class="vip-card">
                    <div class="vip-card-body">
                        <div class="icon-box info"><i class="fas {{ $s['icon'] ?? 'fa-check' }}"></i></div>
                        <h3 class="card-title-vip">{{ $s['title'] ?? '' }}</h3>
                        <p class="card-text-vip">{{ $s['text'] ?? '' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">{{ $settings['services_admin_kicker'] ?? 'Administration & staff' }}</div>
            <h2 class="section-title">{{ $settings['services_admin_title'] ?? 'Operational control for society teams' }}
            </h2>
        </div>
        <div class="row g-4">
            @foreach($adminServices ?? [] as $s)
            <div class="col-md-6 col-lg-4">
                <div class="vip-card">
                    <div class="vip-card-body">
                        <div class="icon-box warning"><i class="fas {{ $s['icon'] ?? 'fa-check' }}"></i></div>
                        <h3 class="card-title-vip">{{ $s['title'] ?? '' }}</h3>
                        <p class="card-text-vip">{{ $s['text'] ?? '' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===================== BILLING (dedicated section) ===================== -->
<section class="section" id="billing">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">{{ $settings['services_billing_kicker'] ?? 'Billing' }}</div>
            <h2 class="section-title">{{ $settings['services_billing_title'] ?? 'Maintenance billing & payments' }}</h2>
            <p class="section-text">{{ $settings['services_billing_text'] ?? 'A complete billing workflow from invoice
                generation to receipt download.' }}</p>
        </div>
        <div class="row g-4">
            @foreach($billingItems ?? [] as $b)
            <div class="col-md-6 col-lg-4">
                <div class="vip-card">
                    <div class="vip-card-accent"></div>
                    <div class="vip-card-body">
                        <div class="icon-box success"><i class="fas {{ $b['icon'] ?? 'fa-check' }}"></i></div>
                        <h3 class="card-title-vip">{{ $b['title'] ?? '' }}</h3>
                        <p class="card-text-vip">{{ $b['text'] ?? '' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===================== COMPLAINTS (dedicated section) ===================== -->
<section class="section section-soft" id="complaints">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">{{ $settings['services_complaints_kicker'] ?? 'Complaints' }}</div>
            <h2 class="section-title">{{ $settings['services_complaints_title'] ?? 'Complaint helpdesk & tracking' }}
            </h2>
            <p class="section-text">{{ $settings['services_complaints_text'] ?? 'Raise, assign and resolve society
                issues through a transparent ticketing workflow.' }}</p>
        </div>
        <div class="row g-4">
            @foreach($complaintItems ?? [] as $c)
            <div class="col-md-6 col-lg-3">
                <div class="vip-card">
                    <div class="vip-card-body text-center">
                        <div class="icon-box warning mx-auto"><i class="fas {{ $c['icon'] ?? 'fa-check' }}"></i></div>
                        <h3 class="card-title-vip">{{ $c['title'] ?? '' }}</h3>
                        <p class="card-text-vip">{{ $c['text'] ?? '' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===================== AMENITIES (dedicated section) ===================== -->
<section class="section" id="amenities">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">{{ $settings['services_amenities_kicker'] ?? 'Amenities' }}</div>
            <h2 class="section-title">{{ $settings['services_amenities_title'] ?? 'Amenity booking' }}</h2>
            <p class="section-text">{{ $settings['services_amenities_text'] ?? 'Check availability and reserve shared
                community facilities directly from the portal.' }}</p>
        </div>
        <div class="row g-4">
            @foreach($amenityItems ?? [] as $a)
            <div class="col-md-6 col-lg-3">
                <div class="vip-card">
                    <div class="vip-card-accent"></div>
                    <div class="vip-card-body">
                        <div class="icon-box"><i class="fas {{ $a['icon'] ?? 'fa-building' }}"></i></div>
                        <h3 class="card-title-vip">{{ $a['title'] ?? '' }}</h3>
                        <p class="card-text-vip">{{ $a['text'] ?? '' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4"><a href="{{ url('/facilities') }}" class="landing-btn landing-btn-primary"><i
                    class="fas fa-calendar-check"></i>Book an Amenity</a></div>
    </div>
</section>

<!-- ===================== EMERGENCY (dedicated section) ===================== -->
<section class="section section-soft" id="emergency">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="section-kicker">{{ $settings['services_emergency_kicker'] ?? 'Emergency' }}</div>
                <h2 class="section-title">{{ $settings['services_emergency_title'] ?? 'Emergency alerts & safety' }}
                </h2>
                <p class="section-text mb-4">{{ $settings['services_emergency_text'] ?? 'Authorized society personnel
                    can broadcast emergency notices, while residents can access an emergency contact directory and
                    interactive siren/alert system.' }}</p>
                <div class="row g-3">
                    @foreach($emergencyItems ?? [] as $e)
                    <div class="col-md-6">
                        <div class="contact-card">
                            <div class="contact-card-icon"><i class="fas {{ $e['icon'] ?? 'fa-bell' }}"></i></div>
                            <div>
                                <h3 class="card-title-vip">{{ $e['title'] ?? '' }}</h3>
                                <p class="card-text-vip">{{ $e['text'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5">
                <div class="emergency-box">
                    <div class="d-flex align-items-center gap-3 mb-3"><i class="fas fa-shield-alt fa-2x"></i>
                        <h3 class="mb-0 fw-bold">{{ $settings['services_emergency_box_title'] ?? 'Stay Protected' }}
                        </h3>
                    </div>
                    <p class="muted mb-3">{{ $settings['services_emergency_box_text'] ?? 'View full emergency
                        procedures, siren information and the contact directory.' }}</p><a
                        href="{{ url('/emergency') }}" class="landing-btn"
                        style="background:#fff;color:#b91c1c!important;"><i class="fas fa-arrow-right"></i>Emergency &
                        Safety</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@extends('layouts.landing')

@section('title', 'Home')

@section('content')
<section class="landing-hero">
    <div class="container position-relative" style="z-index:1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="hero-eyebrow"><i class="fas fa-crown"></i> {{ $settings['home_hero_eyebrow'] ?? 'Smart
                    Society Management' }}</span>
                <h1 class="hero-title">{{ $settings['home_hero_title'] ?? 'A smarter, safer and more connected
                    community.' }}</h1>
                <p class="hero-text">{{ $settings['home_hero_text'] ?? 'Manage residents, maintenance billing, visitor
                    access, amenities, complaints, notices and emergency alerts through one secure web platform.' }}</p>
                <div class="hero-actions">
                    <a href="{{ url('/login') }}" class="landing-btn landing-btn-primary"><i
                            class="fas fa-sign-in-alt"></i>Access Dashboard</a>
                    <a href="{{ url('/services') }}" class="landing-btn landing-btn-outline"><i
                            class="fas fa-arrow-right"></i>Explore Services</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-panel">
                    <div class="hero-panel-item">
                        <div class="hero-panel-icon"><i class="fas fa-gopuram"></i></div>
                        <div><strong>{{ number_format($stats['societies'] ?? 0) }}</strong><br><small
                                class="text-white-50">Societies Managed</small></div>
                    </div>
                    <div class="hero-panel-item">
                        <div class="hero-panel-icon"><i class="fas fa-building"></i></div>
                        <div><strong>{{ number_format($stats['blocks'] ?? 0) }}</strong><br><small
                                class="text-white-50">Blocks</small></div>
                    </div>
                    <div class="hero-panel-item">
                        <div class="hero-panel-icon"><i class="fas fa-house-user"></i></div>
                        <div><strong>{{ number_format($stats['flats'] ?? 0) }}</strong><br><small
                                class="text-white-50">Flats Registered</small></div>
                    </div>
                    <div class="hero-panel-item">
                        <div class="hero-panel-icon"><i class="fas fa-users"></i></div>
                        <div><strong>{{ number_format($stats['residents'] ?? 0) }}</strong><br><small
                                class="text-white-50">Residents Onboard</small></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">One platform</div>
            <h2 class="section-title">Everything your society needs in one place</h2>
            <p class="section-text">SmartSociety centralizes administration, visitor security, maintenance billing,
                complaint resolution, facility booking and community communication.</p>
        </div>
        <div class="row g-4">
            @foreach($homeFeatures ?? [] as $item)
            <div class="col-md-6 col-lg-4">
                <div class="vip-card">
                    <div class="vip-card-accent"></div>
                    <div class="vip-card-body">
                        <div class="icon-box {{ $item['color'] ?? '' }}"><i
                                class="fas {{ $item['icon'] ?? 'fa-check' }}"></i></div>
                        <h3 class="card-title-vip">{{ $item['title'] ?? '' }}</h3>
                        <p class="card-text-vip">{{ $item['text'] ?? '' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===================== ABOUT (dedicated section) ===================== -->
<section class="section" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="section-kicker">About us</div>
                <h2 class="section-title">{{ $settings['home_about_heading'] ?? 'A centralized platform built for
                    community living' }}</h2>
                <p class="section-text mb-4">{{ $settings['home_about_text'] ?? 'SmartSociety is a role-based housing
                    society management system designed for Society Administrators, Residents/Homeowners, Security Guards
                    and Maintenance Staff — replacing manual registers with one secure, accessible platform.' }}</p>
                <ul class="feature-list">
                    @php
                    $aboutPoints = json_decode($settings['home_about_points'] ?? '[]', true) ?: [
                    'Resident and flat management',
                    'Transparent maintenance billing',
                    'Secure visitor and gate verification',
                    'Complaint tracking and emergency alerts',
                    ];
                    @endphp
                    @foreach($aboutPoints as $point)
                    <li><i class="fas fa-check-circle"></i>{{ $point }}</li>
                    @endforeach
                </ul>
                <a href="{{ url('/about') }}" class="landing-btn landing-btn-primary mt-3"><i
                        class="fas fa-building"></i>More About Us</a>
            </div>
            <div class="col-lg-6">
                <div class="vip-card">
                    <div class="vip-card-accent"></div>
                    <div class="vip-card-body">
                        <div class="icon-box"><i class="fas fa-city"></i></div>
                        <h3 class="card-title-vip">{{ $settings['home_why_heading'] ?? 'Why residents and administrators
                            choose SmartSociety' }}</h3>
                        <p class="card-text-vip">{{ $settings['home_why_text'] ?? 'A single, secure and transparent
                            digital platform that connects residents with society administration and essential community
                            services — accessible across desktop and mobile browsers.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="section-kicker">Facilities</div>
                <h2 class="section-title">{{ $settings['home_facilities_heading'] ?? 'Community spaces made easy to
                    discover and book' }}</h2>
                <p class="section-text mb-4">{{ $settings['home_facilities_text'] ?? 'Residents can check availability
                    and reserve shared amenities such as clubhouse, swimming pool, sports courts and party hall.' }}</p>
                <ul class="feature-list">
                    @foreach($facilitiesPoints ?? [] as $point)
                    <li><i class="fas fa-check-circle"></i>{{ $point }}</li>
                    @endforeach
                </ul>
                <a href="{{ url('/facilities') }}" class="landing-btn landing-btn-primary mt-3"><i
                        class="fas fa-building"></i>View Facilities</a>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    @php
                    $amenityIcons =
                    ['fa-swimming-pool','fa-table-tennis','fa-glass-cheers','fa-dumbbell','fa-gopuram','fa-child','fa-parking','fa-tree'];
                    @endphp
                    @forelse($amenities ?? [] as $i => $amenity)
                    <div class="col-6">
                        <div class="mini-stat-vip"><strong><i
                                    class="fas {{ $amenityIcons[$i % count($amenityIcons)] }} text-primary"></i></strong><span>{{
                                $amenity->name }}</span></div>
                    </div>
                    @empty
                    <div class="col-6">
                        <div class="mini-stat-vip"><strong><i
                                    class="fas fa-building text-primary"></i></strong><span>Clubhouse</span></div>
                    </div>
                    <div class="col-6">
                        <div class="mini-stat-vip"><strong><i
                                    class="fas fa-swimming-pool text-info"></i></strong><span>Swimming Pool</span></div>
                    </div>
                    <div class="col-6">
                        <div class="mini-stat-vip"><strong><i
                                    class="fas fa-table-tennis text-success"></i></strong><span>Sports Courts</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mini-stat-vip"><strong><i
                                    class="fas fa-glass-cheers text-warning"></i></strong><span>Party Hall</span></div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== MAINTENANCE (dedicated section) ===================== -->
<section class="section section-soft" id="maintenance">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">Maintenance</div>
            <h2 class="section-title">{{ $settings['home_maintenance_heading'] ?? 'Transparent maintenance billing, made
                simple' }}</h2>
            <p class="section-text">{{ $settings['home_maintenance_text'] ?? 'Residents can view invoices and charge
                breakdowns, track dues, and download receipts, while administration manages billing cycles and
                collections.' }}</p>
        </div>
        <div class="row g-4">
            @foreach($maintenanceItems ?? [] as $m)
            <div class="col-md-6 col-lg-3">
                <div class="vip-card">
                    <div class="vip-card-body text-center">
                        <div class="icon-box {{ $m['color'] ?? '' }} mx-auto"><i
                                class="fas {{ $m['icon'] ?? 'fa-check' }}"></i></div>
                        <h3 class="card-title-vip">{{ $m['title'] ?? '' }}</h3>
                        <p class="card-text-vip">{{ $m['text'] ?? '' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ url('/login') }}" class="landing-btn landing-btn-primary"><i class="fas fa-sign-in-alt"></i>View
                My Bills</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="info-strip">
                    <div class="section-kicker">Security</div>
                    <h2 class="section-title h3">{{ $settings['home_security_heading'] ?? 'Visitor security with digital
                        gate passes' }}</h2>
                    <p class="section-text">{{ $settings['home_security_text'] ?? 'Residents can generate visitor passes
                        for pre-approved guests, delivery drivers and cab operators with custom time windows. Security
                        personnel can verify passes and record visitor entries.' }}</p>
                    <a href="{{ url('/services') }}" class="landing-btn landing-btn-outline mt-3"><i
                            class="fas fa-shield-alt"></i>Security Features</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="emergency-box">
                    <div class="d-flex align-items-center gap-3 mb-3"><i class="fas fa-bell fa-2x"></i>
                        <h3 class="mb-0 fw-bold">{{ $settings['home_emergency_heading'] ?? 'Emergency & Safety' }}</h3>
                    </div>
                    <p class="muted mb-3">{{ $settings['home_emergency_text'] ?? 'Emergency contact directory, emergency
                        notices and interactive siren/alert functionality are part of the SmartSociety scope.' }}</p>
                    <a href="{{ url('/emergency') }}" class="landing-btn"
                        style="background:#fff;color:#b91c1c!important;"><i class="fas fa-arrow-right"></i>Safety
                        Information</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">Community</div>
            <h2 class="section-title">Latest notices</h2>
            <p class="section-text">Official announcements and community updates from the application's notice system.
            </p>
        </div>
        <div class="row g-4">
            @forelse($notices ?? [] as $notice)
            <div class="col-md-4">
                <div class="vip-card">
                    <div class="vip-card-body"><span class="badge-vip badge-vip-info mb-3">{{ $notice->category ??
                            'Notice' }}</span>
                        <h3 class="card-title-vip">{{ $notice->title }}</h3>
                        <p class="card-text-vip">{{ \Illuminate\Support\Str::limit($notice->description, 120) }}</p>
                    </div>
                </div>
            </div>
            @empty
            @foreach(['Maintenance payment schedule','Visitor security reminder','Community update'] as $noticeTitle)
            <div class="col-md-4">
                <div class="vip-card">
                    <div class="vip-card-body">
                        <div class="icon-box info"><i class="fas fa-bullhorn"></i></div>
                        <h3 class="card-title-vip">{{ $noticeTitle }}</h3>
                        <p class="card-text-vip">Official society announcements will be displayed here once notices are
                            published in the system.</p>
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">How it works</div>
            <h2 class="section-title">Simple digital journey</h2>
        </div>
        <div class="row g-4">
            @php
            $howItWorks = json_decode($settings['home_how_it_works'] ?? '[]', true) ?: [
            ['title' => 'Login or register', 'text' => 'Access your role-based SmartSociety dashboard.', 'icon' => 'fa-sign-in-alt', 'color' => ''],
            ['title' => 'Use society services', 'text' => 'Manage bills, visitors, complaints, amenities and notices.', 'icon' => 'fa-concierge-bell', 'color' => 'info'],
            ['title' => 'Stay secure', 'text' => 'Receive alerts and use verified gate/security workflows.', 'icon' => 'fa-shield-alt', 'color' => 'warning'],
            ['title' => 'Stay connected', 'text' => 'Follow society guidelines, events and community updates.', 'icon' => 'fa-bell', 'color' => 'success'],
            ];
            @endphp
            @foreach($howItWorks as $index => $step)
            <div class="col-md-6 col-lg-3">
                <div class="vip-card">
                    <div class="vip-card-body text-center">
                        <div class="icon-box {{ $step['color'] ?? '' }} mx-auto position-relative">
                            <i class="fas {{ $step['icon'] ?? 'fa-check' }}"></i>
                            <span class="number-badge" style="position:absolute; top:-10px; right:-10px; min-width:24px; height:24px; font-size:.75rem;">{{ $index + 1 }}</span>
                        </div>
                        <h3 class="card-title-vip">{{ $step['title'] ?? '' }}</h3>
                        <p class="card-text-vip">{{ $step['text'] ?? '' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===================== CONTACT (dedicated section) ===================== -->
<section class="section section-soft" id="contact">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">Contact</div>
            <h2 class="section-title">Get in touch with us</h2>
            <p class="section-text">Reach out to society administration for assistance, or use the full contact page for
                a direct message form.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="contact-card">
                    <div class="contact-card-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h3 class="card-title-vip">Address</h3>
                        <p class="card-text-vip">{{ $society->address ?? ($settings['contact_address'] ?? 'Society
                            Administration Office') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="contact-card">
                    <div class="contact-card-icon"><i class="fas fa-phone"></i></div>
                    <div>
                        <h3 class="card-title-vip">Phone</h3>
                        <p class="card-text-vip">{{ $society->contact ?? ($settings['contact_phone'] ?? 'Add official
                            society phone number') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="contact-card">
                    <div class="contact-card-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h3 class="card-title-vip">Email</h3>
                        <p class="card-text-vip">{{ $society->contact_email ?? ($settings['contact_email'] ?? 'Add
                            official society email address') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="contact-card">
                    <div class="contact-card-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <h3 class="card-title-vip">Office Hours</h3>
                        <p class="card-text-vip">{{ $settings['contact_office_hours'] ?? 'Add official office timings'
                            }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="{{ url('/contact') }}" class="landing-btn landing-btn-primary"><i
                    class="fas fa-envelope"></i>Contact Us</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="emergency-box d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <h2 class="fw-bold mb-2">{{ $settings['home_cta_heading'] ?? 'Need society assistance?' }}</h2>
                <p class="muted mb-0">{{ $settings['home_cta_text'] ?? 'Use the contact directory or sign in to access
                    role-based services.' }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap"><a href="{{ url('/contact') }}" class="landing-btn"
                    style="background:#fff;color:#1e293b!important;"><i class="fas fa-envelope"></i>Contact Us</a><a
                    href="{{ url('/login') }}" class="landing-btn"
                    style="background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.25);color:#fff!important;"><i
                        class="fas fa-sign-in-alt"></i>Login</a></div>
        </div>
    </div>
</section>

<section class="section section-soft" id="sitemap">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">Sitemap</div>
            <h2 class="section-title">Application navigation</h2>
            <p class="section-text">A simple sitemap to help users understand the flow of the web application.</p>
        </div>
        <div class="row g-3 justify-content-center">
            @foreach($sitemapLinks ?? [] as $map)
            <div class="col-6 col-md-4 col-lg-3"><a href="{{ url($map['url'] ?? '/') }}"
                    class="vip-card d-block text-decoration-none">
                    <div class="vip-card-body d-flex align-items-center gap-3">
                        <div class="icon-box mb-0"><i class="fas {{ $map['icon'] ?? 'fa-link' }}"></i></div><span
                            class="fw-bold text-dark">{{ $map['label'] ?? '' }}</span>
                    </div>
                </a></div>
            @endforeach
        </div>
    </div>
</section>
@endsection
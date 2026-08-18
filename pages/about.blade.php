@extends('layouts.landing')

@section('title', 'About Us')

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="section-kicker text-white-50">{{ $settings['about_hero_kicker'] ?? 'About the platform' }}</div>
        <h1>{{ $settings['about_hero_title'] ?? 'About SmartSociety' }}</h1>
        <p>{{ $settings['about_hero_text'] ?? 'A centralized housing society management system designed to improve
            administration, security, maintenance operations, community communication and resident convenience.' }}</p>
    </div>
</section>
<section class="section section-soft">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7">
                <div class="section-kicker">{{ $settings['about_purpose_kicker'] ?? 'Our purpose' }}</div>
                <h2 class="section-title">{{ $settings['about_purpose_title'] ?? 'One digital platform for a better
                    managed community.' }}</h2>
                <p class="section-text mb-3">{{ $settings['about_purpose_text1'] ?? 'SmartSociety addresses the
                    operational challenges of manual resident records, security checkpoints, maintenance collection,
                    visitor approvals, complaint handling and facility bookings.' }}</p>
                <p class="section-text">{{ $settings['about_purpose_text2'] ?? 'The SRS defines a role-based platform
                    for Society Administrators, Residents/Homeowners, Security Guards and Maintenance Staff, accessible
                    across desktop and mobile browsers.' }}</p>
            </div>
            <div class="col-lg-5">
                <div class="vip-card">
                    <div class="vip-card-accent"></div>
                    <div class="vip-card-body">
                        <div class="icon-box"><i class="fas fa-city"></i></div>
                        <h3 class="card-title-vip">{{ $settings['about_built_heading'] ?? 'Built around community
                            operations' }}</h3>
                        <ul class="feature-list">
                            @foreach($aboutBuiltPoints ?? [] as $point)
                            <li><i class="fas fa-check-circle"></i>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== WHY SMARTSOCIETY (dedicated section) ===================== -->
<section class="section" id="why-smartsociety">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">{{ $settings['about_why_kicker'] ?? 'Why SmartSociety' }}</div>
            <h2 class="section-title">{{ $settings['about_why_title'] ?? 'Why societies choose our platform' }}</h2>
        </div>
        <div class="row g-4">
            @foreach($whySmartSociety ?? [] as $w)
            <div class="col-md-6 col-lg-4">
                <div class="vip-card">
                    <div class="vip-card-accent"></div>
                    <div class="vip-card-body">
                        <div class="icon-box {{ $w['color'] ?? '' }}"><i class="fas {{ $w['icon'] ?? 'fa-check' }}"></i>
                        </div>
                        <h3 class="card-title-vip">{{ $w['title'] ?? '' }}</h3>
                        <p class="card-text-vip">{{ $w['text'] ?? '' }}</p>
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
            <div class="section-kicker">{{ $settings['about_mv_kicker'] ?? 'Mission & Vision' }}</div>
            <h2 class="section-title">{{ $settings['about_mv_title'] ?? 'Designed for secure, transparent community
                management' }}</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="vip-card">
                    <div class="vip-card-accent"></div>
                    <div class="vip-card-body">
                        <div class="icon-box success"><i class="fas fa-bullseye"></i></div>
                        <h3 class="card-title-vip">{{ $settings['about_mission_heading'] ?? 'Mission' }}</h3>
                        <p class="card-text-vip">{{ $settings['about_mission_text'] ?? 'Provide a simple, secure and
                            transparent digital platform that connects residents with society administration and
                            essential community services.' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="vip-card">
                    <div class="vip-card-accent"></div>
                    <div class="vip-card-body">
                        <div class="icon-box info"><i class="fas fa-eye"></i></div>
                        <h3 class="card-title-vip">{{ $settings['about_vision_heading'] ?? 'Vision' }}</h3>
                        <p class="card-text-vip">{{ $settings['about_vision_text'] ?? 'Create a connected residential
                            community where daily society operations are easier to manage, safer to monitor and more
                            accessible to residents.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== STATISTICS (with real numbers) ===================== -->
<section class="section section-soft">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">{{ $settings['about_stats_kicker'] ?? 'Platform at a glance' }}</div>
            <h2 class="section-title">{{ $settings['about_stats_title'] ?? 'Core capabilities' }}</h2>
        </div>
        <div class="row g-3">
            @foreach($aboutStats ?? [] as $stat)
            <div class="col-6 col-lg-3">
                <div class="mini-stat-vip"><strong>{{ $stat['value'] ?? '' }}</strong><span><i
                            class="fas {{ $stat['icon'] ?? '' }} me-1"></i>{{ $stat['label'] ?? '' }}</span></div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
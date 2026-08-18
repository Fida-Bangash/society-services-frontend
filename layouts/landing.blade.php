<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} | @yield('title', 'Home')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">

    <style>
        :root {
            --landing-primary: #4f46e5;
            --landing-primary-dark: #3730a3;
            --landing-info: #0ea5e9;
            --landing-success: #16a34a;
            --landing-warning: #d97706;
            --landing-danger: #dc2626;
            --landing-text: #1e293b;
            --landing-muted: #64748b;
            --landing-soft: #f8f9fc;
            --landing-border: rgba(15, 23, 42, .08);
        }

        html {
            scroll-behavior: smooth;
        }

        body.landing-page {
            margin: 0;
            background: #f8f9fc;
            color: var(--landing-text);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .landing-nav {
            background: rgba(255, 255, 255, .96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--landing-border);
            box-shadow: 0 .15rem .7rem rgba(15, 23, 42, .04);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .landing-brand {
            font-weight: 800;
            color: var(--landing-text) !important;
            letter-spacing: -.02em;
        }

        .landing-brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #4f46e5, #818cf8);
            color: #fff;
            margin-right: .55rem;
            box-shadow: 0 .35rem .8rem rgba(79, 70, 229, .25);
        }

        .landing-nav .nav-link {
            color: #475569 !important;
            font-weight: 600;
            font-size: .88rem;
            padding: .65rem .75rem !important;
            border-radius: 9px;
        }

        .landing-nav .nav-link:hover,
        .landing-nav .nav-link.active {
            color: var(--landing-primary) !important;
            background: rgba(79, 70, 229, .07);
        }

        .landing-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            border: 0;
            border-radius: 10px;
            padding: .7rem 1.05rem;
            font-weight: 700;
            text-decoration: none !important;
            transition: all .18s ease;
        }

        .landing-btn:hover {
            transform: translateY(-2px);
        }

        .landing-btn-primary {
            color: #fff !important;
            background: linear-gradient(135deg, #4f46e5, #4338ca);
            box-shadow: 0 .45rem 1rem rgba(79, 70, 229, .25);
        }

        .landing-btn-outline {
            color: var(--landing-primary) !important;
            background: #fff;
            border: 1.5px solid #e2e8f0;
        }

        .landing-btn-danger {
            color: #fff !important;
            background: linear-gradient(135deg, #dc2626, #ef4444);
            box-shadow: 0 .45rem 1rem rgba(220, 38, 38, .22);
        }

        .landing-hero {
            position: relative;
            overflow: hidden;
            padding: 6.2rem 0 5.4rem;
            background:
                radial-gradient(circle at 12% 18%, rgba(251, 191, 36, .18), transparent 32%),
                radial-gradient(circle at 90% 12%, rgba(14, 165, 233, .20), transparent 30%),
                linear-gradient(135deg, #312e81 0%, #4338ca 48%, #4f46e5 100%);
            color: #fff;
        }

        .landing-hero::before,
        .landing-hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            border: 1px solid rgba(255, 255, 255, .12);
        }

        .landing-hero::before {
            width: 520px;
            height: 520px;
            right: -210px;
            top: -250px;
        }

        .landing-hero::after {
            width: 420px;
            height: 420px;
            left: -210px;
            bottom: -270px;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .42rem .75rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .18);
            font-size: .75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .07em;
        }

        .hero-title {
            font-size: clamp(2.3rem, 5vw, 4.5rem);
            line-height: 1.03;
            font-weight: 850;
            letter-spacing: -.045em;
            margin: 1.1rem 0;
        }

        .hero-text {
            color: rgba(255, 255, 255, .82);
            font-size: 1.05rem;
            max-width: 650px;
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            gap: .75rem;
            flex-wrap: wrap;
            margin-top: 1.6rem;
        }

        .hero-actions .landing-btn-outline {
            background: rgba(255, 255, 255, .10);
            border-color: rgba(255, 255, 255, .25);
            color: #fff !important;
        }

        .hero-panel {
            background: rgba(255, 255, 255, .10);
            border: 1px solid rgba(255, 255, 255, .17);
            border-radius: 22px;
            padding: 1.25rem;
            box-shadow: 0 1rem 3rem rgba(15, 23, 42, .18);
            backdrop-filter: blur(12px);
        }

        .hero-panel-item {
            display: flex;
            align-items: center;
            gap: .8rem;
            padding: .9rem;
            border-radius: 14px;
            background: rgba(255, 255, 255, .08);
            margin-bottom: .7rem;
        }

        .hero-panel-item:last-child {
            margin-bottom: 0;
        }

        .hero-panel-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .14);
        }

        .section {
            padding: 5rem 0;
        }

        .section-soft {
            background: #fff;
        }

        .section-heading {
            max-width: 720px;
            margin: 0 auto 2.7rem;
            text-align: center;
        }

        .section-kicker {
            color: var(--landing-primary);
            font-size: .75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: .55rem;
        }

        .section-title {
            font-size: clamp(1.8rem, 3vw, 2.65rem);
            font-weight: 850;
            letter-spacing: -.035em;
            margin: 0 0 .8rem;
        }

        .section-text {
            color: var(--landing-muted);
            line-height: 1.8;
            margin: 0;
        }

        .vip-card {
            background: #fff;
            border: 0;
            border-radius: 16px;
            box-shadow: 0 .25rem .9rem rgba(15, 23, 42, .06);
            overflow: hidden;
            height: 100%;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .vip-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .75rem 1.6rem rgba(15, 23, 42, .10);
        }

        .vip-card-accent {
            height: 4px;
            background: linear-gradient(90deg, #4f46e5, #818cf8);
        }

        .vip-card-body {
            padding: 1.45rem;
        }

        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(79, 70, 229, .10);
            color: var(--landing-primary);
            font-size: 1.15rem;
            margin-bottom: 1rem;
        }

        .icon-box.info {
            background: rgba(14, 165, 233, .10);
            color: var(--landing-info);
        }

        .icon-box.success {
            background: rgba(22, 163, 74, .10);
            color: var(--landing-success);
        }

        .icon-box.warning {
            background: rgba(217, 119, 6, .10);
            color: var(--landing-warning);
        }

        .icon-box.danger {
            background: rgba(220, 38, 38, .10);
            color: var(--landing-danger);
        }

        .card-title-vip {
            font-size: 1.05rem;
            font-weight: 750;
            margin: 0 0 .45rem;
        }

        .card-text-vip {
            color: var(--landing-muted);
            font-size: .88rem;
            line-height: 1.7;
            margin: 0;
        }

        .mini-stat-vip {
            background: #fff;
            border-radius: 14px;
            padding: 1.15rem;
            text-align: center;
            box-shadow: 0 .2rem .6rem rgba(15, 23, 42, .05);
            border: 1px solid var(--landing-border);
        }

        .mini-stat-vip strong {
            display: block;
            font-size: 1.55rem;
            font-weight: 850;
        }

        .mini-stat-vip span {
            color: var(--landing-muted);
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .feature-list li {
            display: flex;
            gap: .65rem;
            margin: .7rem 0;
            color: #475569;
            font-size: .9rem;
        }

        .feature-list i {
            color: var(--landing-success);
            margin-top: .2rem;
        }

        .info-strip {
            border-radius: 18px;
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(79, 70, 229, .08), rgba(14, 165, 233, .07));
            border: 1px solid rgba(79, 70, 229, .10);
        }

        .emergency-box {
            border-radius: 20px;
            padding: 2rem;
            background: linear-gradient(135deg, #991b1b, #dc2626);
            color: #fff;
            box-shadow: 0 1rem 2.5rem rgba(220, 38, 38, .18);
        }

        .emergency-box .muted {
            color: rgba(255, 255, 255, .78);
        }

        .guideline-item {
            display: flex;
            gap: 1rem;
            padding: 1.1rem 0;
            border-bottom: 1px solid var(--landing-border);
        }

        .guideline-item:last-child {
            border-bottom: 0;
        }

        .number-badge {
            min-width: 38px;
            height: 38px;
            border-radius: 11px;
            background: rgba(79, 70, 229, .10);
            color: var(--landing-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .contact-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.25rem;
            box-shadow: 0 .25rem .9rem rgba(15, 23, 42, .06);
            display: flex;
            gap: 1rem;
            height: 100%;
        }

        .contact-card-icon {
            min-width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(79, 70, 229, .10);
            color: var(--landing-primary);
        }

        .landing-footer {
            background: #0f172a;
            color: #cbd5e1;
            padding: 3.5rem 0 1.25rem;
        }

        .landing-footer a {
            color: #cbd5e1;
            text-decoration: none;
        }

        .landing-footer a:hover {
            color: #fff;
        }

        .footer-title {
            color: #fff;
            font-weight: 750;
            margin-bottom: .85rem;
        }

        .footer-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-list li {
            margin: .45rem 0;
            font-size: .86rem;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, .10);
            margin-top: 2.2rem;
            padding-top: 1.1rem;
            font-size: .8rem;
            color: #94a3b8;
        }

        .page-hero {
            padding: 4.5rem 0;
            background: linear-gradient(135deg, #312e81, #4f46e5);
            color: #fff;
        }

        .page-hero h1 {
            font-weight: 850;
            letter-spacing: -.04em;
            font-size: clamp(2rem, 4vw, 3.3rem);
        }

        .page-hero p {
            max-width: 700px;
            color: rgba(255, 255, 255, .8);
            line-height: 1.8;
        }

        .timeline-step {
            position: relative;
            padding-left: 3.2rem;
            padding-bottom: 1.7rem;
        }

        .timeline-step:last-child {
            padding-bottom: 0;
        }

        .timeline-step::before {
            content: "";
            position: absolute;
            left: 15px;
            top: 34px;
            bottom: -4px;
            width: 2px;
            background: #e2e8f0;
        }

        .timeline-step:last-child::before {
            display: none;
        }

        .timeline-dot {
            position: absolute;
            left: 0;
            top: 0;
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: var(--landing-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: .8rem;
        }

        @media(max-width:991.98px) {
            .landing-nav .navbar-collapse {
                padding-top: .8rem;
            }

            .hero-panel {
                margin-top: 2rem;
            }
        }

        @media(max-width:575.98px) {
            .section {
                padding: 3.7rem 0;
            }

            .landing-hero {
                padding: 4.6rem 0 4rem;
            }

            .hero-actions .landing-btn {
                width: 100%;
            }
        }
    </style>
    @stack('styles')
</head>

<body class="admin-vip landing-page">
    <nav class="navbar navbar-expand-lg landing-nav">
        <div class="container">
            <a class="navbar-brand landing-brand" href="{{ url('/') }}">
                {{ config('app.name') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav"><span
                    class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="landingNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                            href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('about') ? 'active' : '' }}"
                            href="{{ url('/about') }}">About Us</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('services') ? 'active' : '' }}"
                            href="{{ url('/services') }}">Services</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('facilities') ? 'active' : '' }}"
                            href="{{ url('/facilities') }}">Facilities</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('guidelines') ? 'active' : '' }}"
                            href="{{ url('/guidelines') }}">Guidelines</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('emergency') ? 'active' : '' }}"
                            href="{{ url('/emergency') }}">Emergency</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('contact') ? 'active' : '' }}"
                            href="{{ url('/contact') }}">Contact</a></li>
                </ul>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    @guest
                    <a href="{{ url('/login') }}" class="landing-btn landing-btn-outline">Login</a>
                    <a href="{{ url('/register') }}" class="landing-btn landing-btn-primary">Register</a>
                    @else
                    @php
                    $authUser = auth()->user();
                    $userDashboardRoute = $authUser->dashboardRoute();
                    $userProfileRoute = $authUser->profileRoute();
                    @endphp
                    <div class="dropdown">
                        <a href="#" class="landing-btn landing-btn-outline dropdown-toggle" id="landingUserDropdown"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ $authUser->profile_photo ? asset('storage/'.$authUser->profile_photo) : asset('images/avatars/01.png') }}"
                                alt="{{ $authUser->name }}" class="rounded-circle"
                                style="width:26px;height:26px;object-fit:cover;">
                            {{ $authUser->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="landingUserDropdown">
                            @if ($userDashboardRoute && Route::has($userDashboardRoute))
                            <li><a class="dropdown-item" href="{{ route($userDashboardRoute) }}"><i
                                        class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                            @endif
                            @if ($userProfileRoute && Route::has($userProfileRoute))
                            <li><a class="dropdown-item" href="{{ route($userProfileRoute) }}"><i
                                        class="fas fa-user me-2"></i>Profile</a></li>
                            @endif
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a href="javascript:void(0)" class="dropdown-item"
                                        onclick="event.preventDefault(); this.closest('form').submit();"><i
                                            class="fas fa-sign-out-alt me-2"></i>Log out</a>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="landing-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="footer-title"><i class="fas fa-building me-2"></i>{{ config('app.name') }}</div>
                    <p class="small" style="line-height:1.8;color:#94a3b8;max-width:460px;">A secure, responsive housing
                        society management platform for residents, administrators, security personnel and maintenance
                        staff.</p>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="footer-title">Explore</div>
                    <ul class="footer-list">
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li><a href="{{ url('/facilities') }}">Facilities</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="footer-title">Community</div>
                    <ul class="footer-list">
                        <li><a href="{{ url('/guidelines') }}">Guidelines</a></li>
                        <li><a href="{{ url('/emergency') }}">Emergency & Safety</a></li>
                        <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                        <li><a href="{{ url('/login') }}">Resident Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <div class="footer-title">Quick Access</div>
                    <p class="small mb-2"><i class="fas fa-shield-alt me-2"></i>Secure visitor verification</p>
                    <p class="small mb-2"><i class="fas fa-file-invoice-dollar me-2"></i>Maintenance billing</p>
                    <p class="small mb-0"><i class="fas fa-bell me-2"></i>Emergency alerts</p>
                </div>
            </div>
            <div class="footer-bottom d-flex justify-content-between flex-wrap gap-2">
                <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
                <span>Smart Society Management System</span>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
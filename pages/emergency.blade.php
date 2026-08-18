@extends('layouts.landing')

@section('title', 'Emergency & Safety')

@push('styles')
<style>
    .quick-contact-strip { display:flex;flex-wrap:wrap;gap:.75rem; }
    .quick-contact-btn {
        display:inline-flex;align-items:center;gap:.6rem;
        background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.25);
        border-radius:12px;padding:.7rem 1.1rem;color:#fff!important;
        text-decoration:none!important;font-weight:700;font-size:.9rem;
    }
    .quick-contact-btn:hover { background:#fff;color:#b91c1c!important;transform:translateY(-2px); }
    .quick-contact-btn i { font-size:1rem; }
</style>
@endpush

@section('content')
<section class="page-hero" style="background:linear-gradient(135deg,#7f1d1d,#dc2626);">
    <div class="container">
        <div class="section-kicker text-white-50">{{ $heroKicker }}</div>
        <h1>{{ $heroTitle }}</h1>
        <p>{{ $heroText }}</p>

        {{-- ===================== QUICK CONTACT (click-to-call) — admin managed ===================== --}}
        @if ($quickContacts->isNotEmpty())
            <div class="quick-contact-strip mt-4">
                @foreach ($quickContacts as $btn)
                    <a href="{{ $btn->button_link ?: 'tel:' }}" class="quick-contact-btn">
                        <i class="fas {{ $btn->icon ?: 'fa-phone' }}"></i>{{ $btn->title }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="section section-soft">
    <div class="container">

        {{-- ===================== EMERGENCY ALERT INFORMATION — admin managed ===================== --}}
        @foreach ($alertItems as $alert)
            <div class="emergency-box mb-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <div class="d-flex gap-3 align-items-start">
                            <i class="fas {{ $alert->icon ?: 'fa-bell' }} fa-2x"></i>
                            <div>
                                <h2 class="fw-bold">{{ $alert->title }}</h2>
                                <p class="muted mb-0">{{ $alert->description }}</p>
                            </div>
                        </div>
                    </div>
                    @if ($alert->button_label)
                        <div class="col-lg-4 text-lg-end">
                            <a href="{{ $alert->button_link ?: url('/login') }}" class="landing-btn" style="background:#fff;color:#b91c1c!important;">
                                <i class="fas fa-sign-in-alt"></i>{{ $alert->button_label }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach

        {{-- ===================== EMERGENCY DIRECTORY — reuses Emergency Contact Directory ===================== --}}
        <div class="section-heading">
            <div class="section-kicker">{{ $contactsKicker }}</div>
            <h2 class="section-title">{{ $contactsTitle }}</h2>
            <p class="section-text">{{ $contactsText }}</p>
        </div>
        <div class="row g-4">
            @forelse ($contacts as $contact)
                <div class="col-md-6 col-lg-4">
                    <a href="tel:{{ $contact->phone }}" class="contact-card text-decoration-none">
                        <div class="contact-card-icon"><i class="fas fa-phone"></i></div>
                        <div>
                            <h3 class="card-title-vip">{{ $contact->name }}</h3>
                            <p class="card-text-vip">{{ $contact->phone }}</p>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted mb-0">No emergency contacts have been published yet. Please check back soon.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ===================== SIREN INFORMATION — admin managed ===================== --}}
<section class="section">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="section-kicker">{{ $sirenKicker }}</div>
                <h2 class="section-title">{{ $sirenTitle }}</h2>
                <p class="section-text mb-4">{{ $sirenText }}</p>

                @if ($sirenInstructions->isNotEmpty())
                    <ul class="feature-list">
                        @foreach ($sirenInstructions as $instruction)
                            <li><i class="fas {{ $instruction->icon ?: 'fa-check-circle' }}"></i>{{ $instruction->description ?: $instruction->title }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="col-lg-6">
                @foreach ($sirenCards as $card)
                    <div class="vip-card mb-3">
                        <div class="vip-card-accent"></div>
                        <div class="vip-card-body">
                            <div class="icon-box danger"><i class="fas {{ $card->icon ?: 'fa-volume-up' }}"></i></div>
                            <h3 class="card-title-vip">{{ $card->title }}</h3>
                            <p class="card-text-vip">{{ $card->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ===================== SAFETY PROCEDURES — admin managed ===================== --}}
<section class="section section-soft">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">{{ $proceduresKicker }}</div>
            <h2 class="section-title">{{ $proceduresTitle }}</h2>
        </div>
        <div class="row g-4">
            @foreach ($safetyProcedures as $step)
                <div class="col-md-6 col-lg-3">
                    <div class="vip-card">
                        <div class="vip-card-body text-center">
                            <div class="icon-box danger mx-auto"><i class="fas {{ $step->icon ?: 'fa-check-circle' }}"></i></div>
                            <h3 class="card-title-vip">{{ $step->title }}</h3>
                            <p class="card-text-vip">{{ $step->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

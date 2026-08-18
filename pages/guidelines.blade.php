@extends('layouts.landing')

@section('title', $heroTitle)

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
            <div class="col-lg-8">
                <div class="vip-card">
                    <div class="vip-card-body">
                        @forelse($guidelineItems as $i => $g)
                        <div class="guideline-item">
                            <div class="number-badge"><i class="fas {{ $g['icon'] ?? 'fa-check' }}"></i></div>
                            <div>
                                <h3 class="card-title-vip">{{ $g['title'] ?? '' }}</h3>
                                <p class="card-text-vip">{{ $g['text'] ?? '' }}</p>
                            </div>
                        </div>
                        @empty
                        <p class="card-text-vip">No guidelines published yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="vip-card mb-4">
                    <div class="vip-card-body">
                        <div class="icon-box danger"><i class="fas {{ $importantIcon }}"></i></div>
                        <h3 class="card-title-vip">{{ $importantTitle }}</h3>
                        <p class="card-text-vip">{{ $importantText }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Floating emergency widget --}}
<div class="emergency-float">
    <a href="{{ $emergencyBtnUrl }}" class="emergency-float-btn" aria-label="{{ $emergencyBtnLabel }}">
        <span class="emergency-float-ring"></span>
        <span class="emergency-float-icon"><i class="fas fa-shield-alt"></i></span>
        <span class="emergency-float-text">
            <strong>{{ $emergencyTitle }}</strong>
            <small>{{ $emergencyBtnLabel }}</small>
        </span>
    </a>
</div>

@push('styles')
<style>
    .emergency-float {
        position: fixed;
        right: 1.5rem;
        bottom: 1.5rem;
        z-index: 1040;
    }

    .emergency-float-btn {
        display: flex;
        align-items: center;
        gap: .85rem;
        padding: .7rem 1.35rem .7rem .7rem;
        background: linear-gradient(135deg, #991b1b, var(--landing-danger));
        color: #fff;
        border-radius: 999px;
        text-decoration: none;
        box-shadow: 0 .6rem 1.8rem rgba(220, 38, 38, .35);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .emergency-float-btn:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 1rem 2.2rem rgba(220, 38, 38, .45);
    }

    .emergency-float-icon {
        position: relative;
        width: 44px;
        height: 44px;
        flex: none;
        border-radius: 50%;
        background: rgba(255, 255, 255, .18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .emergency-float-ring {
        position: absolute;
        inset: 0;
        border-radius: 999px;
        box-shadow: 0 0 0 0 rgba(220, 38, 38, .55);
        animation: emergency-pulse 2.2s ease-out infinite;
        pointer-events: none;
    }

    @keyframes emergency-pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(220, 38, 38, .45);
        }

        70% {
            box-shadow: 0 0 0 16px rgba(220, 38, 38, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(220, 38, 38, 0);
        }
    }

    .emergency-float-text {
        display: flex;
        flex-direction: column;
        line-height: 1.25;
        white-space: nowrap;
    }

    .emergency-float-text strong {
        font-size: .95rem;
    }

    .emergency-float-text small {
        opacity: .85;
        font-size: .75rem;
    }

    @media (max-width: 575.98px) {
        .emergency-float {
            right: 1rem;
            bottom: 1rem;
        }

        .emergency-float-btn {
            padding: .6rem;
        }

        .emergency-float-text {
            display: none;
        }
    }
</style>
@endpush
@endsection
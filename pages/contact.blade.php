@extends('layouts.landing')

@section('title', $settings['contact_hero_title'] ?? 'Contact Us')

@push('styles')
<style>
    .map-embed { border-radius:16px;overflow:hidden;box-shadow:0 .25rem .9rem rgba(15,23,42,.08);border:1px solid var(--landing-border); }
    .map-embed iframe { width:100%;height:340px;border:0;display:block; }
</style>
@endpush

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="section-kicker text-white-50">{{ $settings['contact_hero_kicker'] ?? 'Get in touch' }}</div>
        <h1>{{ $settings['contact_hero_title'] ?? 'Contact Us' }}</h1>
        <p>{{ $settings['contact_hero_text'] ?? '' }}</p>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="row g-4">

            {{-- Info column: admin-managed Contact Us cards --}}
            <div class="col-lg-5">
                <div class="section-kicker">{{ $settings['contact_info_kicker'] ?? 'Society office' }}</div>
                <h2 class="section-title">{{ $settings['contact_info_title'] ?? 'We are here to help' }}</h2>
                @if(!empty($settings['contact_info_text']))
                    <p class="section-text mb-4">{{ $settings['contact_info_text'] }}</p>
                @endif

                <div class="d-grid gap-3">
                    @forelse ($contactItems as $item)
                        <div class="contact-card">
                            <div class="contact-card-icon"><i class="fas {{ $item->icon }}"></i></div>
                            <div>
                                <h3 class="card-title-vip">{{ $item->title }}</h3>
                                @if($item->link)
                                    <p class="card-text-vip"><a href="{{ $item->link }}">{{ $item->value }}</a></p>
                                @else
                                    <p class="card-text-vip">{{ $item->value }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">Contact information has not been published yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Contact form --}}
            <div class="col-lg-7">
                <div class="vip-card">
                    <div class="vip-card-accent"></div>
                    <div class="vip-card-body">
                        <div class="section-kicker">{{ $settings['contact_form_kicker'] ?? 'Send a message' }}</div>
                        <h2 class="section-title h3">{{ $settings['contact_form_title'] ?? 'Contact form' }}</h2>

                        @if (session('contact_success'))
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle"></i> {{ session('contact_success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-circle"></i> Please correct the errors below and try again.
                            </div>
                        @endif

                        <form method="POST" action="{{ route('landing.contact.store') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label-vip">Name</label>
                                    <input type="text" name="name" class="form-control-vip" value="{{ old('name') }}" placeholder="Your name" required>
                                    @error('name') <span class="form-error-vip">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-vip">Email</label>
                                    <input type="email" name="email" class="form-control-vip" value="{{ old('email') }}" placeholder="you@example.com" required>
                                    @error('email') <span class="form-error-vip">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-vip">Phone</label>
                                    <input type="text" name="phone" class="form-control-vip" value="{{ old('phone') }}" placeholder="Phone number">
                                    @error('phone') <span class="form-error-vip">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-vip">Subject</label>
                                    <input type="text" name="subject" class="form-control-vip" value="{{ old('subject') }}" placeholder="Subject" required>
                                    @error('subject') <span class="form-error-vip">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label-vip">Message</label>
                                    <textarea name="message" rows="6" class="form-control-vip" placeholder="Write your message..." required>{{ old('message') }}</textarea>
                                    @error('message') <span class="form-error-vip">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="landing-btn landing-btn-primary">
                                        <i class="fas fa-paper-plane"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Map --}}
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div class="section-kicker">{{ $settings['contact_map_kicker'] ?? 'Location' }}</div>
            <h2 class="section-title">{{ $settings['contact_map_title'] ?? 'Society location' }}</h2>
            @if(!empty($settings['contact_map_text']))
                <p class="section-text">{{ $settings['contact_map_text'] }}</p>
            @endif
        </div>

        @if(!empty($settings['contact_map_embed_url']))
            <div class="map-embed">
                <iframe src="{{ $settings['contact_map_embed_url'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        @endif

        <div class="text-center mt-4">
            <a href="{{ $settings['contact_cta_url'] ?? url('/login') }}" class="landing-btn landing-btn-outline">
                <i class="fas fa-sign-in-alt"></i>{{ $settings['contact_cta_label'] ?? 'Resident Login' }}
            </a>
        </div>
    </div>
</section>
@endsection

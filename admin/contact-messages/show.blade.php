@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Message from {{ $contactMessage->name }}" module="Contact Page" />

    <div class="mb-3">
        <a href="{{ route('admin.contact-messages.index') }}" class="btn-vip btn-vip-secondary btn-vip-sm">
            <i class="fas fa-arrow-left"></i> Back to Messages
        </a>
    </div>

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-body">
            <div class="form-section-vip"><strong>Name:</strong> {{ $contactMessage->name }}</div>
            <div class="form-section-vip"><strong>Email:</strong> {{ $contactMessage->email }}</div>
            @if($contactMessage->phone)
                <div class="form-section-vip"><strong>Phone:</strong> {{ $contactMessage->phone }}</div>
            @endif
            <div class="form-section-vip"><strong>Subject:</strong> {{ $contactMessage->subject }}</div>
            <div class="form-section-vip"><strong>Received:</strong> {{ $contactMessage->created_at->format('d M Y, h:i A') }}</div>
            <div class="form-section-vip">
                <strong>Message:</strong>
                <div class="panel-card p-3 mt-2" style="white-space:pre-wrap;">{{ $contactMessage->message }}</div>
            </div>
        </div>
        <div class="panel-card-footer">
            <a href="mailto:{{ $contactMessage->email }}" class="btn-vip btn-vip-primary">Reply by Email</a>
            <form action="{{ route('admin.contact-messages.destroy', $contactMessage->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this message?');">
                @csrf @method('DELETE')
                <button class="btn-vip btn-vip-danger">Delete</button>
            </form>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

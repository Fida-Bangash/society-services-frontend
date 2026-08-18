@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Contact Page Settings" module="Contact Page" />

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('admin.contact-items.index') }}" class="btn-vip btn-vip-secondary btn-vip-sm">
            <i class="fas fa-arrow-left"></i> Back to Info Cards
        </a>
    </div>

    <div class="panel-card panel-card-accent-primary">
        <form action="{{ route('admin.contact-settings.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="panel-card-body">
                @foreach($fields as $key => $label)
                    <div class="form-section-vip">
                        <label class="form-label-vip">{{ $label }}</label>
                        @if(str_contains($key, '_text'))
                            <textarea name="{{ $key }}" class="form-control-vip" rows="2">{{ old($key, $values[$key] ?? '') }}</textarea>
                        @else
                            <input type="text" name="{{ $key }}" class="form-control-vip" value="{{ old($key, $values[$key] ?? '') }}">
                        @endif
                        @error($key) <span class="form-error-vip">{{ $message }}</span> @enderror
                    </div>
                @endforeach
            </div>
            <div class="panel-card-footer">
                <button type="submit" class="btn-vip btn-vip-primary">Save Changes</button>
                <a href="{{ url('/contact') }}" target="_blank" class="btn-vip btn-vip-secondary">Preview Contact Page</a>
            </div>
        </form>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

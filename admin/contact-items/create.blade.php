@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Add Info Card" module="Contact Page" />

    <div class="panel-card panel-card-accent-primary">
        <form action="{{ route('admin.contact-items.store') }}" method="POST">
            @csrf
            <div class="panel-card-body">
                <div class="form-section-vip">
                    <label class="form-label-vip">Icon (Font Awesome class)</label>
                    <input type="text" name="icon" class="form-control-vip" value="{{ old('icon', 'fa-info-circle') }}" placeholder="e.g. fa-phone">
                    @error('icon') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Title</label>
                    <input type="text" name="title" class="form-control-vip" value="{{ old('title') }}" placeholder="e.g. Phone" required>
                    @error('title') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Value / Text</label>
                    <textarea name="value" class="form-control-vip" rows="2" required>{{ old('value') }}</textarea>
                    @error('value') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Link (optional — e.g. tel:+123456, mailto:office@example.com, https://...)</label>
                    <input type="text" name="link" class="form-control-vip" value="{{ old('link') }}">
                    @error('link') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Sort Order (leave blank to add at end)</label>
                    <input type="number" name="sort_order" class="form-control-vip" value="{{ old('sort_order') }}" min="0">
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        Active (visible on the public Contact Us page)
                    </label>
                </div>
            </div>
            <div class="panel-card-footer">
                <button type="submit" class="btn-vip btn-vip-primary">Save</button>
                <a href="{{ route('admin.contact-items.index') }}" class="btn-vip btn-vip-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

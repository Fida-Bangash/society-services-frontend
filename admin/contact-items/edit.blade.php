@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Edit Info Card" module="Contact Page" />

    <div class="panel-card panel-card-accent-primary">
        <form action="{{ route('admin.contact-items.update', $contactItem->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="panel-card-body">
                <div class="form-section-vip">
                    <label class="form-label-vip">Icon (Font Awesome class)</label>
                    <input type="text" name="icon" class="form-control-vip" value="{{ old('icon', $contactItem->icon) }}">
                    @error('icon') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Title</label>
                    <input type="text" name="title" class="form-control-vip" value="{{ old('title', $contactItem->title) }}" required>
                    @error('title') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Value / Text</label>
                    <textarea name="value" class="form-control-vip" rows="2" required>{{ old('value', $contactItem->value) }}</textarea>
                    @error('value') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Link (optional)</label>
                    <input type="text" name="link" class="form-control-vip" value="{{ old('link', $contactItem->link) }}">
                    @error('link') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control-vip" value="{{ old('sort_order', $contactItem->sort_order) }}" min="0">
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $contactItem->is_active) ? 'checked' : '' }}>
                        Active (visible on the public Contact Us page)
                    </label>
                </div>
            </div>
            <div class="panel-card-footer">
                <button type="submit" class="btn-vip btn-vip-primary">Update</button>
                <a href="{{ route('admin.contact-items.index') }}" class="btn-vip btn-vip-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

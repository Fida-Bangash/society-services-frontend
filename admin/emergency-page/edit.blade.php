@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Edit Emergency Page Content" module="Emergency Page Content" />

    <div class="panel-card panel-card-accent-danger">
        <form action="{{ route('admin.emergency-page.update', $item->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="panel-card-body">
                <div class="form-section-vip">
                    <label class="form-label-vip">Section</label>
                    <select name="section" class="form-control-vip" required>
                        @foreach ($sections as $key => $label)
                            <option value="{{ $key }}" @selected(old('section', $item->section) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('section') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">Icon (Font Awesome class, e.g. fa-shield-alt)</label>
                    <input type="text" name="icon" class="form-control-vip" value="{{ old('icon', $item->icon) }}" placeholder="fa-shield-alt">
                    @error('icon') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">Title / Label</label>
                    <input type="text" name="title" class="form-control-vip" value="{{ old('title', $item->title) }}">
                    @error('title') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">Description</label>
                    <textarea name="description" class="form-control-vip" rows="3">{{ old('description', $item->description) }}</textarea>
                    @error('description') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">Button Label (optional)</label>
                    <input type="text" name="button_label" class="form-control-vip" value="{{ old('button_label', $item->button_label) }}">
                    @error('button_label') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">Button / Link URL (optional)</label>
                    <input type="text" name="button_link" class="form-control-vip" value="{{ old('button_link', $item->button_link) }}"
                           placeholder="tel:+911234567890 or /login or https://...">
                    @error('button_link') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))>
                        Active (shown on the public page)
                    </label>
                </div>
            </div>
            <div class="panel-card-footer">
                <button type="submit" class="btn-vip btn-vip-primary">Update</button>
                <a href="{{ route('admin.emergency-page.index') }}" class="btn-vip btn-vip-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

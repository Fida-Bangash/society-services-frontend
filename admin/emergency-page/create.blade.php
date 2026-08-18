@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Add Emergency Page Content" module="Emergency Page Content" />

    <div class="panel-card panel-card-accent-danger">
        <form action="{{ route('admin.emergency-page.store') }}" method="POST">
            @csrf
            <div class="panel-card-body">
                <div class="form-section-vip">
                    <label class="form-label-vip">Section</label>
                    <select name="section" class="form-control-vip" required>
                        @foreach ($sections as $key => $label)
                            <option value="{{ $key }}" @selected(old('section', $selectedSection) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('section') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">Icon (Font Awesome class, e.g. fa-shield-alt)</label>
                    <input type="text" name="icon" class="form-control-vip" value="{{ old('icon') }}" placeholder="fa-shield-alt">
                    @error('icon') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">Title / Label</label>
                    <input type="text" name="title" class="form-control-vip" value="{{ old('title') }}"
                           placeholder="e.g. Security Desk / Emergency Alert System">
                    @error('title') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">Description</label>
                    <textarea name="description" class="form-control-vip" rows="3">{{ old('description') }}</textarea>
                    @error('description') <span class="form-error-vip">{{ $message }}</span> @enderror
                    <small class="text-muted">For a siren instruction bullet, put the bullet text here; Title can be left blank.</small>
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">Button Label (optional)</label>
                    <input type="text" name="button_label" class="form-control-vip" value="{{ old('button_label') }}"
                           placeholder="e.g. Access Portal">
                    @error('button_label') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">Button / Link URL (optional)</label>
                    <input type="text" name="button_link" class="form-control-vip" value="{{ old('button_link') }}"
                           placeholder="tel:+911234567890 or /login or https://...">
                    @error('button_link') <span class="form-error-vip">{{ $message }}</span> @enderror
                    <small class="text-muted">For a click-to-call quick contact button, use a <code>tel:</code> link, e.g. <code>tel:+911234567890</code>.</small>
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                        Active (shown on the public page)
                    </label>
                </div>
            </div>
            <div class="panel-card-footer">
                <button type="submit" class="btn-vip btn-vip-primary">Save</button>
                <a href="{{ route('admin.emergency-page.index') }}" class="btn-vip btn-vip-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

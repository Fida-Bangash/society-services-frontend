@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Edit Emergency Contact" module="Emergency Directory" />

    <div class="panel-card panel-card-accent-danger">
        <form action="{{ route('admin.emergency-directory.update', $contact->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="panel-card-body">
                <div class="form-section-vip">
                    <label class="form-label-vip">Category</label>
                    <select name="category" class="form-control-vip" required>
                        @foreach (\App\Models\EmergencyDirectoryContact::CATEGORIES as $cat)
                            <option value="{{ $cat }}" @selected($contact->category === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Name</label>
                    <input type="text" name="name" class="form-control-vip" value="{{ old('name', $contact->name) }}" required>
                    @error('name') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Phone</label>
                    <input type="text" name="phone" class="form-control-vip" value="{{ old('phone', $contact->phone) }}" required>
                    @error('phone') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Alt. Phone (optional)</label>
                    <input type="text" name="alt_phone" class="form-control-vip" value="{{ old('alt_phone', $contact->alt_phone) }}">
                </div>
            </div>
            <div class="panel-card-footer">
                <button type="submit" class="btn-vip btn-vip-primary">Update</button>
                <a href="{{ route('admin.emergency-directory.index') }}" class="btn-vip btn-vip-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

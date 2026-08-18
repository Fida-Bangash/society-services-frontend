@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="New Notice" module="Notices" />

    <div class="panel-card panel-card-accent-primary">
        <form action="{{ route('admin.notices.store') }}" method="POST">
            @csrf
            <div class="panel-card-body">
                <div class="form-section-vip">
                    <label class="form-label-vip">Title</label>
                    <input type="text" name="title" class="form-control-vip" value="{{ old('title') }}" required>
                    @error('title') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Category</label>
                    <select name="category" id="notice-category" class="form-control-vip" required>
                        <option value="Announcement">Announcement</option>
                        <option value="Event">Event</option>
                        <option value="Guideline">Guideline</option>
                        <option value="Emergency">Emergency</option>
                    </select>
                    @error('category') <span class="form-error-vip">{{ $message }}</span> @enderror
                    <small id="emergency-warning" class="form-hint-vip text-danger d-none">
                        <i class="fas fa-exclamation-triangle"></i>
                        This will also sound the emergency siren for every resident, guard, and staff member immediately.
                    </small>
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Event Date (optional)</label>
                    <input type="date" name="event_date" class="form-control-vip" value="{{ old('event_date') }}">
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Description</label>
                    <textarea name="description" class="form-control-vip" rows="5" required>{{ old('description') }}</textarea>
                    @error('description') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="panel-card-footer">
                <button type="submit" class="btn-vip btn-vip-primary" id="notice-submit-btn">Publish</button>
                <a href="{{ route('admin.notices.index') }}" class="btn-vip btn-vip-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('notice-category').addEventListener('change', function () {
        const isEmergency = this.value === 'Emergency';
        document.getElementById('emergency-warning').classList.toggle('d-none', !isEmergency);
        const btn = document.getElementById('notice-submit-btn');
        btn.textContent = isEmergency ? 'Publish & Sound Siren' : 'Publish';
        btn.classList.toggle('btn-vip-danger', isEmergency);
        btn.classList.toggle('btn-vip-primary', !isEmergency);
    });
</script>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

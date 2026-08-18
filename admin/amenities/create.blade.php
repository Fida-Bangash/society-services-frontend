@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="New Amenity" module="Amenities" />

    <div class="panel-card panel-card-accent-primary">
        <form action="{{ route('admin.amenities.store') }}" method="POST">
            @csrf
            <div class="panel-card-body">
                <div class="form-section-vip">
                    <label class="form-label-vip">Name</label>
                    <input type="text" name="name" class="form-control-vip" value="{{ old('name') }}" required>
                    @error('name') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Description</label>
                    <textarea name="description" class="form-control-vip" rows="3">{{ old('description') }}</textarea>
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Icon</label>
                    <select name="icon" class="form-control-vip">
                        <option value="" {{ old('icon') === null ? 'selected' : '' }}>Auto (based on name)</option>
                        @foreach([
                            'fa-swimming-pool' => 'Swimming Pool',
                            'fa-building' => 'Clubhouse / Building',
                            'fa-table-tennis' => 'Sports Court',
                            'fa-basketball-ball' => 'Basketball',
                            'fa-dumbbell' => 'Gym / Fitness',
                            'fa-glass-cheers' => 'Party Hall',
                            'fa-tree' => 'Garden / Lawn',
                            'fa-child-reaching' => 'Play Area',
                            'fa-book' => 'Library',
                            'fa-film' => 'Theatre',
                            'fa-spa' => 'Yoga / Spa',
                            'fa-couch' => 'Lounge',
                            'fa-users' => 'Community Space',
                        ] as $value => $label)
                        <option value="{{ $value }}" {{ old('icon') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('icon') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="row">
                    <div class="col-md-4 form-section-vip">
                        <label class="form-label-vip">Capacity per slot</label>
                        <input type="number" name="capacity" class="form-control-vip" min="1" value="{{ old('capacity', 1) }}" required>
                        @error('capacity') <span class="form-error-vip">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-4 form-section-vip">
                        <label class="form-label-vip">Slot duration (minutes)</label>
                        <input type="number" name="slot_minutes" class="form-control-vip" min="15" step="15" value="{{ old('slot_minutes', 60) }}" required>
                        @error('slot_minutes') <span class="form-error-vip">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 form-section-vip">
                        <label class="form-label-vip">Opens at</label>
                        <input type="time" name="opens_at" class="form-control-vip" value="{{ old('opens_at', '08:00') }}" required>
                    </div>
                    <div class="col-md-4 form-section-vip">
                        <label class="form-label-vip">Closes at</label>
                        <input type="time" name="closes_at" class="form-control-vip" value="{{ old('closes_at', '22:00') }}" required>
                        @error('closes_at') <span class="form-error-vip">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="panel-card-footer">
                <button type="submit" class="btn-vip btn-vip-primary">Add Amenity</button>
                <a href="{{ route('admin.amenities.index') }}" class="btn-vip btn-vip-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

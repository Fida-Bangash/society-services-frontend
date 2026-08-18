@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="My Profile" module="Maintenance Staff" />

    <div class="row g-3">
        <div class="col-md-8">
            <div class="panel-card panel-card-accent-primary">
                <div class="panel-card-header">
                    <h3>Profile Details</h3>
                </div>
                <form action="{{ route('maintenance.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="panel-card-body">
                        <div class="text-center mb-3">
                            <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('images/default-avatar.png') }}"
                                 alt="Profile Photo"
                                 class="rounded-circle"
                                 style="width: 120px; height: 120px; object-fit: cover;">
                            <div class="mt-2">
                                <input type="file" name="photo" class="form-control-vip">
                            </div>
                            @error('photo') <span class="form-error-vip">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-section-vip">
                            <label class="form-label-vip" for="name">Full Name</label>
                            <input type="text" name="name" id="name" class="form-control-vip" value="{{ old('name', $user->name) }}" required>
                            @error('name') <span class="form-error-vip">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-section-vip">
                            <label class="form-label-vip" for="email">Email Address</label>
                            <input type="email" id="email" class="form-control-vip" value="{{ $user->email }}" disabled>
                            <small class="form-hint-vip">Email cannot be changed. Contact admin if needed.</small>
                        </div>

                        <div class="form-section-vip">
                            <label class="form-label-vip" for="contact">Contact Number</label>
                            <input type="text" name="contact" id="contact" class="form-control-vip" value="{{ old('contact', $user->contact) }}">
                            @error('contact') <span class="form-error-vip">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-section-vip">
                            <label class="form-label-vip" for="cnic">CNIC / ID Number</label>
                            <input type="text" name="cnic" id="cnic" class="form-control-vip" value="{{ old('cnic', $user->cnic) }}">
                            @error('cnic') <span class="form-error-vip">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-section-vip mb-0">
                            <label class="form-label-vip" for="address">Address</label>
                            <textarea name="address" id="address" class="form-control-vip" rows="3">{{ old('address', $user->address) }}</textarea>
                            @error('address') <span class="form-error-vip">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="panel-card-footer">
                        <button type="submit" class="btn-vip btn-vip-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel-card panel-card-accent-warning">
                <div class="panel-card-header">
                    <h3>Change Password</h3>
                </div>
                <form action="{{ route('maintenance.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="panel-card-body">
                        <div class="form-section-vip">
                            <label class="form-label-vip" for="current_password">Current Password</label>
                            <input type="password" name="current_password" id="current_password" class="form-control-vip" required>
                            @error('current_password') <span class="form-error-vip">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-section-vip">
                            <label class="form-label-vip" for="password">New Password</label>
                            <input type="password" name="password" id="password" class="form-control-vip" required>
                            @error('password') <span class="form-error-vip">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-section-vip mb-0">
                            <label class="form-label-vip" for="password_confirmation">Confirm New Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control-vip" required>
                        </div>
                    </div>
                    <div class="panel-card-footer">
                        <button type="submit" class="btn-vip btn-vip-warning">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

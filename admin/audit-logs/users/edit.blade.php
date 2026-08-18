@extends('layouts.app')

@section('title', config('app.name') . ' | ' . ucwords($title))

@section('content')
<div class="admin-vip">

    @include('partials._select2Assests')

    <form action="{{ route('admin.users.update', $listings->id) }}" method="POST" enctype="multipart/form-data">
        {{ method_field('PUT') }}
        @csrf

        <x-content-header :title="$title" :module="$module" />

        <div class="panel-card panel-card-accent-primary">
            <div class="panel-card-header">
                <h3>Edit User</h3>
                <a href="{{ route('admin.users.list') }}" class="btn-vip btn-vip-outline btn-vip-sm">
                    <i class="fas fa-list"></i> View List
                </a>
            </div>

            <div class="panel-card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="form-section-vip mb-0">
                            <label class="form-label-vip" for="name"> {{ __('labels.name') }} </label>
                            <input type="text" name="name" value="{{ old('name', $listings->name) }}" id="name" class="form-control-vip {{ $errors->has('name') ? 'is-invalid' : '' }}" placeholder="{{ __('placeholders.name') }}" autocomplete="off" />
                            @if($errors->has('name'))
                                <span class="form-error-vip">{{ $errors->first('name') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-section-vip mb-0">
                            <label class="form-label-vip" for="email"> Email </label>
                            <input type="email" name="email" value="{{ old('email', $listings->email) }}" id="email" class="form-control-vip {{ $errors->has('email') ? 'is-invalid' : '' }}" placeholder="Enter Email" autocomplete="off" />
                            @if($errors->has('email'))
                                <span class="form-error-vip">{{ $errors->first('email') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-section-vip mb-0">
                            <label class="form-label-vip" for="role">Role</label>
                            <select name="role" id="role" class="form-control-vip select2 {{ $errors->has('role') ? 'is-invalid' : '' }}">
                                <option value="">Select Role</option>
                                @foreach($roles as $id => $name)
                                    <option value="{{ $id }}" {{ (old("role", $listings->role_id) == $id ? "selected" : "") }}>{{ ucwords($name) }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('role'))
                                <span class="form-error-vip">{{ $errors->first('role') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-section-vip mb-0">
                            <label class="form-label-vip" for="password"> Password </label>
                            <input type="password" name="password" id="password" class="form-control-vip {{ $errors->has('password') ? 'is-invalid' : '' }}" placeholder="Leave blank to keep current password" autocomplete="off" />
                            @if($errors->has('password'))
                                <span class="form-error-vip">{{ $errors->first('password') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-section-vip mb-0">
                            <label class="form-label-vip" for="password_confirmation"> Confirm Password </label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control-vip" placeholder="Confirm Password" autocomplete="off" />
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-section-vip mb-0">
                            <label class="form-label-vip" for="status"> Status </label>
                            <select name="status" id="status" class="form-control-vip select2 {{ $errors->has('status') ? 'is-invalid' : '' }}">
                                <option value="1" {{ (old("status", $listings->status) == '1' ? "selected" : "") }}>Active</option>
                                <option value="0" {{ (old("status", $listings->status) == '0' ? "selected" : "") }}>Inactive</option>
                            </select>
                            @if($errors->has('status'))
                                <span class="form-error-vip">{{ $errors->first('status') }}</span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            <div class="panel-card-footer">
                <button type="submit" class="btn-vip btn-vip-primary"><i class="far fa-hand-point-up"></i>&nbsp; Update</button>
            </div>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

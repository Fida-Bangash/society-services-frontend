@extends('layouts.app')

@section('title', config('app.name') . ' | ' . ucwords($title))

@section('content')
<div class="admin-vip">
    <x-content-header :title="$title" :module="$module" />

    <div class="row g-3">

        <!-- Add Role -->
        <div class="col-md-4">
            <div class="panel-card panel-card-accent-primary">
                <div class="panel-card-header">
                    <h3><i class="fa fa-plus-circle text-primary"></i>&nbsp; Add Role</h3>
                </div>

                <form action="{{ route('admin.permissions.store-role') }}" method="POST">
                    @csrf
                    <div class="panel-card-body">
                        <div class="form-section-vip">
                            <label class="form-label-vip" for="name">Role Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" id="name"
                                   class="form-control-vip {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                   placeholder="e.g. Manager, Accountant" autocomplete="off" />
                            @if($errors->has('name'))
                                <span class="form-error-vip">{{ $errors->first('name') }}</span>
                            @endif
                        </div>

                        <button type="submit" class="btn-vip btn-vip-primary">Add Role</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Roles & Permissions -->
        <div class="col-md-8">
            <div class="panel-card panel-card-accent-info">
                <div class="panel-card-header">
                    <h3><i class="fas fa-lock text-info"></i>&nbsp; Roles &amp; Page Access</h3>
                </div>

                <div class="panel-card-body">
                    @if($roles->isEmpty())
                        <p class="text-muted mb-0">No roles yet. Add a role from the left to get started.</p>
                    @else
                        <div id="rolesAccordion">
                            @foreach($roles as $role)
                                <div class="role-card">
                                    <div class="role-card-header">
                                        <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $role->id }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="collapse-{{ $role->id }}">
                                            <i class="fas fa-user-tag"></i>&nbsp; {{ ucwords($role->name) }}
                                        </button>
                                        <a href="{{ route('admin.permissions.delete-role', $role->id) }}" class="btn-vip btn-vip-danger btn-vip-sm" title="Delete Role" onclick="return confirm('Do you really want to remove this role?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>

                                    <div id="collapse-{{ $role->id }}" class="collapse @if($loop->first) show @endif" data-bs-parent="#rolesAccordion">
                                        <div class="role-card-body">
                                            <form action="{{ route('admin.permissions.update', $role->id) }}" method="POST">
                                                @csrf
                                                @method('POST')

                                                <p class="text-muted">Check the pages this role is allowed to see in the sidebar. Unchecked pages stay hidden and blocked for this role.</p>

                                                <div class="row">
                                                    @foreach($permissions as $permission)
                                                        <div class="col-md-4">
                                                            <div class="form-check mb-2">
                                                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}" id="permission-{{ $role->id }}-{{ $permission->id }}" {{ $role->permissions->contains('id', $permission->id) ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="permission-{{ $role->id }}-{{ $permission->id }}">
                                                                    {{ ucwords($permission->name) }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <button type="submit" class="btn-vip btn-vip-primary mt-2">
                                                    Save Permissions
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection
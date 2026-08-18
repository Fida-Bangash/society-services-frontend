@extends('layouts.guard-app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Log Staff Entry" module="Staff Log" />

    <div class="panel-card panel-card-accent-primary">
        <form action="{{ route('guard.staff-logs.store') }}" method="POST">
            @csrf
            <div class="panel-card-body">
                <div class="form-section-vip">
                    <label class="form-label-vip">Staff Member (if registered)</label>
                    <select name="staff_id" class="form-control-vip">
                        <option value="">-- Not a system user --</option>
                        @foreach ($staffMembers as $staff)
                            <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Staff Name</label>
                    <input type="text" name="staff_name" class="form-control-vip" required>
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Role</label>
                    <input type="text" name="role" class="form-control-vip" placeholder="e.g. Housekeeping, Electrician">
                </div>
            </div>
            <div class="panel-card-footer">
                <button class="btn-vip btn-vip-primary">Log Entry</button>
                <a href="{{ route('guard.staff-logs.index') }}" class="btn-vip btn-vip-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

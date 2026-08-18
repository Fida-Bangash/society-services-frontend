@extends('layouts.guard-app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Staff Entry/Exit Log" module="Staff Log" />

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="mb-3">
        <a href="{{ route('guard.staff-logs.create') }}" class="btn-vip btn-vip-primary btn-vip-sm">
            <i class="fas fa-user-plus"></i> Log Staff Entry
        </a>
    </div>

    <div class="panel-card panel-card-accent-secondary">
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip">
                    <thead>
                        <tr>
                            <th>Staff</th>
                            <th>Role</th>
                            <th>Entry</th>
                            <th>Exit</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td>{{ $log->staff_name }}</td>
                                <td>{{ $log->role ?? '-' }}</td>
                                <td>{{ $log->entry_at->format('h:i A') }}</td>
                                <td>{{ $log->exit_at?->format('h:i A') ?? '-' }}</td>
                                <td>
                                    @unless ($log->exit_at)
                                        <form action="{{ route('guard.staff-logs.exit', $log->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-secondary btn-vip-sm">Mark Exit</button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">No staff logged today.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

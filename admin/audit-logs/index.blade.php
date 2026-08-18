@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Audit Log" module="Audit Log" />

    <div class="panel-card panel-card-accent-secondary">
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip">
                    <thead>
                        <tr>
                            <th>Date/Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Record</th>
                            <th>Old Value</th>
                            <th>New Value</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td>{{ $log->created_at }}</td>
                                <td>{{ $log->user->name ?? 'System' }}</td>
                                <td>{{ $log->action }}</td>
                                <td>{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</td>
                                <td>{{ $log->old_value }}</td>
                                <td>{{ $log->new_value }}</td>
                                <td>{{ $log->ip_address }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No audit records yet.</td>
                            </tr>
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

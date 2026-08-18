@extends('layouts.guard-app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Visitor Log Entry" module="Visitor Log" />

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="mb-3">
        <a href="{{ route('guard.visitor-logs.create') }}" class="btn-vip btn-vip-primary btn-vip-sm">
            <i class="fas fa-user-plus"></i> Log Walk-in Visitor
        </a>
    </div>

    <div class="panel-card panel-card-accent-info">
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Visitor</th>
                            <th>Vehicle No.</th>
                            <th>Flat</th>
                            <th>Entry</th>
                            <th>Exit</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td>
                                    @if ($log->photo_path)
                                        <img src="{{ asset('storage/' . $log->photo_path) }}" width="40" height="40" style="object-fit:cover;border-radius:8px;">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $log->visitor_name }}</td>
                                <td>{{ $log->vehicle_number ?? '-' }}</td>
                                <td>{{ $log->flat->flat_no }}</td>
                                <td>{{ $log->entry_at->format('h:i A') }}</td>
                                <td>{{ $log->exit_at?->format('h:i A') ?? '-' }}</td>
                                <td>
                                    @unless ($log->exit_at)
                                        <form action="{{ route('guard.visitor-logs.exit', $log->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-secondary btn-vip-sm">Mark Exit</button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-muted">No walk-in visitors logged today.</td></tr>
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

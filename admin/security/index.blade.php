@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Security Supervision" module="Entry/Exit Logs" />

    <form method="GET" class="d-flex align-items-center gap-2 mb-3">
        <label class="form-label-vip mb-0">Date</label>
        <input type="date" name="date" value="{{ $date }}" class="form-control-vip" style="max-width:200px;" onchange="this.form.submit()">
    </form>

    <div class="panel-card panel-card-accent-info">
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip">
                    <thead>
                        <tr>
                            <th>Source</th>
                            <th>Visitor</th>
                            <th>Type</th>
                            <th>Flat</th>
                            <th>Entry</th>
                            <th>Exit</th>
                            <th>Logged By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($entries as $entry)
                            <tr>
                                <td>
                                    <span class="badge-vip {{ $entry['source'] === 'Gate Pass' ? 'badge-vip-info' : 'badge-vip-secondary' }}">
                                        {{ $entry['source'] }}
                                    </span>
                                </td>
                                <td>{{ $entry['visitor'] }}</td>
                                <td>{{ $entry['type'] }}</td>
                                <td>{{ $entry['flat'] }}</td>
                                <td>{{ $entry['entry_at']?->format('h:i A') }}</td>
                                <td>{{ $entry['exit_at']?->format('h:i A') ?? '-' }}</td>
                                <td>{{ $entry['logged_by'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-muted">No entries for this date.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

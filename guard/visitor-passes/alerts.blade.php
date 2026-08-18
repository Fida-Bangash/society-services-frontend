@extends('layouts.guard-app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Overstay &amp; Delivery Alerts" module="Gate Passes" />

    <div class="panel-card panel-card-accent-danger">
        <div class="panel-card-header">
            <h5>Delivery Alerts ({{ $deliveryAlerts->count() }})</h5>
        </div>
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip mb-0">
                    <thead>
                        <tr>
                            <th>Visitor</th>
                            <th>Source</th>
                            <th>Flat</th>
                            <th>Checked In</th>
                            <th>Duration</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($deliveryAlerts as $item)
                            @php
                                $isPass = $item instanceof \App\Models\VisitorPass;
                                $checkedInAt = $isPass ? $item->checked_in_at : $item->entry_at;
                            @endphp
                            <tr class="table-danger">
                                <td>{{ $item->visitor_name }}</td>
                                <td><span class="badge-vip {{ $isPass ? 'badge-vip-info' : 'badge-vip-secondary' }}">{{ $isPass ? 'Gate Pass' : 'Walk-in' }}</span></td>
                                <td>{{ $item->flat->flat_no ?? '-' }}</td>
                                <td>{{ $checkedInAt?->format('d M Y, h:i A') }}</td>
                                <td>{{ $checkedInAt?->diffForHumans(now(), true) }}</td>
                                <td>
                                    @if ($isPass)
                                        <form action="{{ route('guard.visitor-passes.check-out', $item->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-secondary btn-vip-sm">Check Out</button>
                                        </form>
                                    @else
                                        <form action="{{ route('guard.visitor-logs.exit', $item->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-secondary btn-vip-sm">Mark Exit</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-muted">No delivery overstays right now.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="panel-card panel-card-accent-warning">
        <div class="panel-card-header">
            <h5>Other Overstay Alerts ({{ $otherAlerts->count() }})</h5>
        </div>
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip mb-0">
                    <thead>
                        <tr>
                            <th>Visitor</th>
                            <th>Type</th>
                            <th>Source</th>
                            <th>Flat</th>
                            <th>Checked In</th>
                            <th>Duration</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($otherAlerts as $item)
                            @php
                                $isPass = $item instanceof \App\Models\VisitorPass;
                                $checkedInAt = $isPass ? $item->checked_in_at : $item->entry_at;
                            @endphp
                            <tr class="table-warning">
                                <td>{{ $item->visitor_name }}</td>
                                <td>{{ ucfirst($item->visitor_type) }}</td>
                                <td><span class="badge-vip {{ $isPass ? 'badge-vip-info' : 'badge-vip-secondary' }}">{{ $isPass ? 'Gate Pass' : 'Walk-in' }}</span></td>
                                <td>{{ $item->flat->flat_no ?? '-' }}</td>
                                <td>{{ $checkedInAt?->format('d M Y, h:i A') }}</td>
                                <td>{{ $checkedInAt?->diffForHumans(now(), true) }}</td>
                                <td>
                                    @if ($isPass)
                                        <form action="{{ route('guard.visitor-passes.check-out', $item->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-secondary btn-vip-sm">Check Out</button>
                                        </form>
                                    @else
                                        <form action="{{ route('guard.visitor-logs.exit', $item->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-secondary btn-vip-sm">Mark Exit</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-muted">No other overstaying visitors right now.</td></tr>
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

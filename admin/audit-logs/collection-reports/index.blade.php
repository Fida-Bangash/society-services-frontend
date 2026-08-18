@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Billing Engine" module="Collection Reports" />

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-3">
            <select name="society_id" class="form-control-vip" onchange="this.form.submit()">
                <option value="">All Societies</option>
                @foreach($societies as $society)
                    <option value="{{ $society->id }}" @selected(request('society_id') == $society->id)>
                        {{ $society->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="year" class="form-control-vip" onchange="this.form.submit()">
                @for($y = now()->year; $y >= now()->year - 4; $y--)
                    <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
                @endfor
            </select>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="mini-stat mini-stat-light">
                <h4>₹{{ number_format($summary['total_billed'], 2) }}</h4>
                <small>Total Billed</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mini-stat mini-stat-success">
                <h4>₹{{ number_format($summary['total_collected'], 2) }}</h4>
                <small>Collected</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mini-stat mini-stat-warning">
                <h4>₹{{ number_format($summary['total_pending'], 2) }}</h4>
                <small>Pending</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mini-stat mini-stat-secondary">
                <h4>{{ $summary['collection_rate'] }}%</h4>
                <small>Collection Rate</small>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="panel-card panel-card-accent-primary">
                <div class="panel-card-header">
                    <h5>Month-wise Breakdown</h5>
                </div>
                <div class="panel-card-body p-0">
                    <div class="table-responsive">
                        <table class="table-vip">
                            <thead>
                                <tr><th>Month</th><th>Billed</th><th>Collected</th><th>Pending</th></tr>
                            </thead>
                            <tbody>
                                @forelse($byMonth as $month => $row)
                                    <tr>
                                        <td>{{ $month }}</td>
                                        <td>₹{{ number_format($row['billed'], 2) }}</td>
                                        <td>₹{{ number_format($row['collected'], 2) }}</td>
                                        <td>₹{{ number_format($row['pending'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-secondary py-4">No data for this year.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="panel-card panel-card-accent-info">
                <div class="panel-card-header">
                    <h5>Society-wise Breakdown</h5>
                </div>
                <div class="panel-card-body p-0">
                    <div class="table-responsive">
                        <table class="table-vip">
                            <thead>
                                <tr><th>Society</th><th>Billed</th><th>Collected</th><th>Pending</th></tr>
                            </thead>
                            <tbody>
                                @forelse($bySociety as $row)
                                    <tr>
                                        <td>{{ $row['name'] }}</td>
                                        <td>₹{{ number_format($row['billed'], 2) }}</td>
                                        <td>₹{{ number_format($row['collected'], 2) }}</td>
                                        <td>₹{{ number_format($row['pending'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-secondary py-4">No data for this year.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

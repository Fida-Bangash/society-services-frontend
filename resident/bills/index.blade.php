@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Maintenance Bills" module="Bills" />

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-body">
            <form method="GET" action="{{ route('resident.bills.index') }}">
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label-vip">Status</label>
                        <select name="status" class="form-control-vip">
                            <option value="">All Status</option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label-vip">Month</label>
                        <input type="month" name="month" value="{{ request('month') }}" class="form-control-vip">
                    </div>
                    <div class="col-md-4 d-flex align-items-end gap-2">
                        <button type="submit" class="btn-vip btn-vip-primary">Filter</button>
                        <a href="{{ route('resident.bills.index') }}" class="btn-vip btn-vip-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="panel-card panel-card-accent-info">
        <div class="panel-card-header">
            <h3>Bills History</h3>
        </div>
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip mb-0">
                    <thead>
                        <tr>
                            <th>Bill No.</th>
                            <th>Billing Month</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bills as $bill)
                            <tr>
                                <td><strong>{{ $bill->bill_number ?? 'N/A' }}</strong></td>
                                <td>{{ $bill->billing_month ? $bill->billing_month->format('F Y') : 'N/A' }}</td>
                                <td>Rs. {{ number_format($bill->total_amount, 2) }}</td>
                                <td>{{ $bill->due_date ? $bill->due_date->format('d M Y') : 'N/A' }}</td>
                                <td>
                                    @if($bill->bill_status === 'paid')
                                        <span class="badge-vip badge-vip-success">Paid</span>
                                    @elseif($bill->bill_status === 'overdue')
                                        <span class="badge-vip badge-vip-danger">Overdue</span>
                                    @else
                                        <span class="badge-vip badge-vip-warning">Unpaid</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('resident.bills.show', $bill) }}" class="btn-vip btn-vip-info btn-vip-sm">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    @if($bill->bill_status === 'paid')
                                        <a href="{{ route('resident.bills.receipt', $bill) }}" class="btn-vip btn-vip-success btn-vip-sm">
                                            <i class="fas fa-file-pdf"></i> Receipt
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4">No maintenance bills found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($bills->hasPages())
                <div class="p-3">
                    {{ $bills->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <div class="vip-page-header">
        <div>
            <h4>Maintenance Bill</h4>
            <p class="text-secondary mb-0">{{ $bill->bill_number }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('resident.bills.index') }}" class="btn-vip btn-vip-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            @if($bill->bill_status === 'paid')
                <a href="{{ route('resident.bills.receipt', $bill) }}" class="btn-vip btn-vip-danger">
                    <i class="fas fa-file-pdf"></i> Download Receipt
                </a>
            @endif
        </div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    @if($bill->bill_status !== 'paid')
        <div class="panel-card panel-card-accent-primary">
            <div class="panel-card-header">
                <h3>Pay Now</h3>
            </div>
            <div class="panel-card-body">
                <form method="POST" action="{{ route('resident.bills.pay', $bill->id) }}">
                    @csrf
                    <div class="form-section-vip">
                        <label class="form-label-vip">Payment Method</label>
                        <select name="payment_method" class="form-control-vip" required>
                            <option value="">Select method</option>
                            <option value="upi">UPI</option>
                            <option value="card">Credit / Debit Card</option>
                            <option value="netbanking">Net Banking</option>
                            <option value="wallet">Wallet</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-vip btn-vip-primary">
                        Pay Rs. {{ number_format($bill->total_amount, 2) }}
                    </button>

                    <small class="form-hint-vip d-block mt-2">
                        This is a simulated payment for demo purposes — no real transaction occurs.
                    </small>
                </form>
            </div>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-md-8">
            <div class="panel-card panel-card-accent-info">
                <div class="panel-card-header">
                    <h3>Bill Breakdown</h3>
                </div>
                <div class="panel-card-body p-0">
                    <table class="table-vip mb-0">
                        <tr><td>Maintenance Charges</td><td class="text-end">Rs. {{ number_format($bill->maintenance_charges, 2) }}</td></tr>
                        <tr><td>Water Charges</td><td class="text-end">Rs. {{ number_format($bill->water_charges, 2) }}</td></tr>
                        <tr><td>Security Charges</td><td class="text-end">Rs. {{ number_format($bill->security_charges, 2) }}</td></tr>
                        <tr><td>Other Charges</td><td class="text-end">Rs. {{ number_format($bill->other_charges, 2) }}</td></tr>
                        <tr><th>Total</th><th class="text-end">Rs. {{ number_format($bill->total_amount, 2) }}</th></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel-card panel-card-accent-secondary">
                <div class="panel-card-header">
                    <h3>Bill Information</h3>
                </div>
                <div class="panel-card-body">
                    <p><strong>Bill Number:</strong><br>{{ $bill->bill_number }}</p>
                    <p><strong>Billing Month:</strong><br>{{ $bill->billing_month ? $bill->billing_month->format('F Y') : 'N/A' }}</p>
                    <p><strong>Due Date:</strong><br>{{ $bill->due_date ? $bill->due_date->format('d M Y') : 'N/A' }}</p>
                    <p>
                        <strong>Status:</strong><br>
                        @if($bill->bill_status === 'paid')
                            <span class="badge-vip badge-vip-success">PAID</span>
                        @elseif($bill->bill_status === 'overdue')
                            <span class="badge-vip badge-vip-danger">OVERDUE</span>
                        @else
                            <span class="badge-vip badge-vip-warning">UNPAID</span>
                        @endif
                    </p>
                    @if($bill->paid_at)
                        <p><strong>Paid At:</strong><br>{{ $bill->paid_at->format('d M Y h:i A') }}</p>
                    @endif
                    @if($bill->payment_method)
                        <p><strong>Payment Method:</strong><br>{{ ucfirst($bill->payment_method) }}</p>
                    @endif
                    @if($bill->payment_reference)
                        <p class="mb-0"><strong>Payment Reference:</strong><br>{{ $bill->payment_reference }}</p>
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

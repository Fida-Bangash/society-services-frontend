@extends('layouts.guard-app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Log Walk-in Visitor" module="Visitor Log" />

    <div class="panel-card panel-card-accent-primary">
        <form action="{{ route('guard.visitor-logs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="panel-card-body">
                <div class="form-section-vip">
                    <label class="form-label-vip">Target Flat</label>
                    <select name="flat_id" class="form-control-vip" required>
                        <option value="">Select flat</option>
                        @foreach ($flats as $flat)
                            <option value="{{ $flat->id }}">{{ $flat->flat_no }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Visitor Name</label>
                    <input type="text" name="visitor_name" class="form-control-vip" required>
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Visitor Contact</label>
                    <input type="text" name="visitor_contact" class="form-control-vip">
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Vehicle Number</label>
                    <input type="text" name="vehicle_number" class="form-control-vip">
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Visitor Type</label>
                    <select name="visitor_type" class="form-control-vip" required>
                        <option value="guest">Guest</option>
                        <option value="delivery">Delivery</option>
                        <option value="cab">Cab</option>
                    </select>
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Purpose (optional)</label>
                    <input type="text" name="purpose" class="form-control-vip">
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Visitor Photo</label>
                    <input type="file" name="photo" accept="image/*" class="form-control-vip">
                </div>
            </div>
            <div class="panel-card-footer">
                <button class="btn-vip btn-vip-primary">Log Entry</button>
                <a href="{{ route('guard.visitor-logs.index') }}" class="btn-vip btn-vip-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

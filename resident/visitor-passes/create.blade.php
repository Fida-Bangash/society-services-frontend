@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="New Gate Pass" module="Gate Passes" />

    <div class="panel-card panel-card-accent-primary">
        <form action="{{ route('resident.visitor-passes.store') }}" method="POST">
            @csrf
            <div class="panel-card-body">
                <div class="form-section-vip">
                    <label class="form-label-vip">Flat</label>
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
                    <label class="form-label-vip">Visitor Type</label>
                    <select name="visitor_type" class="form-control-vip" required>
                        <option value="guest">Guest</option>
                        <option value="delivery">Delivery</option>
                        <option value="cab">Cab / Ride</option>
                    </select>
                </div>

                <div class="form-section-vip">
                    <label class="form-label-vip">Purpose (optional)</label>
                    <input type="text" name="purpose" class="form-control-vip">
                </div>

                <div class="row">
                    <div class="col-md-6 form-section-vip">
                        <label class="form-label-vip">Valid From</label>
                        <input type="datetime-local" name="valid_from" class="form-control-vip" required>
                    </div>
                    <div class="col-md-6 form-section-vip">
                        <label class="form-label-vip">Valid Until</label>
                        <input type="datetime-local" name="valid_until" class="form-control-vip" required>
                    </div>
                </div>
            </div>
            <div class="panel-card-footer">
                <button class="btn-vip btn-vip-primary">Generate Gate Pass</button>
            </div>
        </form>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

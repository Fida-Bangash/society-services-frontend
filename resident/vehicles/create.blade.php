@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Add Vehicle" module="Flat #{{ $flat->flat_no }}" />

    <div class="row">
        <div class="col-md-8">
            <div class="panel-card panel-card-accent-secondary">
                <div class="panel-card-header">
                    <h3>New Vehicle Details</h3>
                </div>
                <form action="{{ route('resident.vehicles.store', $flat->id) }}" method="POST">
                    @csrf
                    <div class="panel-card-body">
                        @include('resident.vehicles._form')
                    </div>
                    <div class="panel-card-footer">
                        <button type="submit" class="btn-vip btn-vip-primary">Save Vehicle</button>
                        <a href="{{ route('resident.vehicles.index', $flat->id) }}" class="btn-vip btn-vip-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

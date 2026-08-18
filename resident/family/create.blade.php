@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Add Family Member" module="Flat #{{ $flat->flat_no }}" />

    <div class="row">
        <div class="col-md-8">
            <div class="panel-card panel-card-accent-info">
                <div class="panel-card-header">
                    <h3>New Member Details</h3>
                </div>
                <form action="{{ route('resident.family.store', $flat->id) }}" method="POST">
                    @csrf
                    <div class="panel-card-body">
                        @include('resident.family._form')
                    </div>
                    <div class="panel-card-footer">
                        <button type="submit" class="btn-vip btn-vip-primary">Save Member</button>
                        <a href="{{ route('resident.family.index', $flat->id) }}" class="btn-vip btn-vip-secondary">Cancel</a>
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

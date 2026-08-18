@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Edit Emergency Contact" module="Flat #{{ $flat->flat_no }}" />

    <div class="row">
        <div class="col-md-8">
            <div class="panel-card panel-card-accent-danger">
                <div class="panel-card-header">
                    <h3>Update Contact Details</h3>
                </div>
                <form action="{{ route('resident.emergency-contacts.update', [$flat->id, $contact->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="panel-card-body">
                        @include('resident.emergency-contacts._form')
                    </div>
                    <div class="panel-card-footer">
                        <button type="submit" class="btn-vip btn-vip-primary">Update Contact</button>
                        <a href="{{ route('resident.emergency-contacts.index', $flat->id) }}" class="btn-vip btn-vip-secondary">Cancel</a>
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

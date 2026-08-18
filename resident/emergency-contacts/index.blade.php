@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Emergency Contacts" module="Flat #{{ $flat->flat_no }}" />

    <div class="panel-card panel-card-accent-danger">
        <div class="panel-card-header">
            <h3>Emergency Contacts for Flat #{{ $flat->flat_no }}</h3>
            <a href="{{ route('resident.emergency-contacts.create', $flat->id) }}" class="btn-vip btn-vip-primary btn-vip-sm">
                <i class="fas fa-plus"></i> Add Contact
            </a>
        </div>

        <div class="panel-card-body p-0">
            @if ($contacts->isEmpty())
                <p class="text-muted mb-0 p-4">No emergency contacts have been added yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table-vip mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Relationship</th>
                                <th>Primary Phone</th>
                                <th>Alternate Phone</th>
                                <th>Primary Contact</th>
                                <th style="width: 180px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($contacts as $contact)
                                <tr>
                                    <td>{{ $contact->name }}</td>
                                    <td>{{ $contact->relationship ?? 'N/A' }}</td>
                                    <td>{{ $contact->primary_phone }}</td>
                                    <td>{{ $contact->alternate_phone ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge-vip {{ $contact->is_primary ? 'badge-vip-success' : 'badge-vip-secondary' }}">
                                            {{ $contact->is_primary ? 'Yes' : 'No' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('resident.emergency-contacts.edit', [$flat->id, $contact->id]) }}" class="btn-vip btn-vip-warning btn-vip-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('resident.emergency-contacts.destroy', [$flat->id, $contact->id]) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Remove this emergency contact?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-vip btn-vip-danger btn-vip-sm">
                                                <i class="fas fa-trash"></i> Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="panel-card-footer">
            <a href="{{ route('resident.flats.show', $flat->id) }}" class="btn-vip btn-vip-secondary">
                <i class="fas fa-arrow-left"></i> Back to Flat Details
            </a>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

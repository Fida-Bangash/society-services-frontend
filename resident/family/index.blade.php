@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Family / Tenant Members" module="Flat #{{ $flat->flat_no }}" />

    <div class="panel-card panel-card-accent-info">
        <div class="panel-card-header">
            <h3>Members of Flat #{{ $flat->flat_no }}</h3>
            <a href="{{ route('resident.family.create', $flat->id) }}" class="btn-vip btn-vip-primary btn-vip-sm">
                <i class="fas fa-plus"></i> Add Member
            </a>
        </div>

        <div class="panel-card-body p-0">
            @if ($members->isEmpty())
                <p class="text-muted mb-0 p-4">No family members or tenants have been added yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table-vip mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Relation</th>
                                <th>Age</th>
                                <th>Contact</th>
                                <th>Currently Residing</th>
                                <th style="width: 160px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($members as $member)
                                <tr>
                                    <td>{{ $member->name }}</td>
                                    <td>{{ $member->relation }}</td>
                                    <td>{{ $member->age ?? 'N/A' }}</td>
                                    <td>{{ $member->contact ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge-vip {{ $member->is_resident ? 'badge-vip-success' : 'badge-vip-secondary' }}">
                                            {{ $member->is_resident ? 'Yes' : 'No' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('resident.family.edit', [$flat->id, $member->id]) }}" class="btn-vip btn-vip-warning btn-vip-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('resident.family.destroy', [$flat->id, $member->id]) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Remove this member from the flat?');">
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

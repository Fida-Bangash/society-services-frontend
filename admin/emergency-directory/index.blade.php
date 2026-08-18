@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Emergency Contact Directory" module="Emergency Directory" />

    {{-- @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif --}}

    <div class="mb-3">
        <a href="{{ route('admin.emergency-directory.create') }}" class="btn-vip btn-vip-primary btn-vip-sm">
            <i class="fas fa-plus"></i> Add Contact
        </a>
    </div>

    <div class="panel-card panel-card-accent-danger">
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Alt. Phone</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($contacts as $contact)
                            <tr>
                                <td>{{ $contact->category }}</td>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->phone }}</td>
                                <td>{{ $contact->alt_phone ?? '-' }}</td>
                                <td>
                                    @if ($contact->is_active)
                                        <span class="badge-vip badge-vip-success">Active</span>
                                    @else
                                        <span class="badge-vip badge-vip-secondary">Disabled</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.emergency-directory.edit', $contact->id) }}" class="btn-vip btn-vip-info btn-vip-sm">Edit</a>
                                    @if ($contact->is_active)
                                        <form action="{{ route('admin.emergency-directory.disable', $contact->id) }}" method="POST" class="d-inline">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-secondary btn-vip-sm">Disable</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">No emergency contacts added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $contacts->links() }}
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

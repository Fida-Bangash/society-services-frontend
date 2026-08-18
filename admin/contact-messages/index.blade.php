@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Contact Messages" module="Contact Page" />

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('admin.contact-items.index') }}" class="btn-vip btn-vip-secondary btn-vip-sm">
            <i class="fas fa-arrow-left"></i> Back to Contact Page
        </a>
    </div>

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Received</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($messages as $message)
                            <tr class="{{ $message->is_read ? '' : 'fw-bold' }}">
                                <td>
                                    @if (!$message->is_read)
                                        <span class="badge-vip badge-vip-info">New</span>
                                    @endif
                                </td>
                                <td>{{ $message->name }}</td>
                                <td>{{ $message->email }}</td>
                                <td>{{ $message->subject }}</td>
                                <td>{{ $message->created_at->format('d M Y, h:i A') }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.contact-messages.show', $message->id) }}" class="btn-vip btn-vip-info btn-vip-sm">View</a>
                                    <form action="{{ route('admin.contact-messages.destroy', $message->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this message?');">
                                        @csrf @method('DELETE')
                                        <button class="btn-vip btn-vip-danger btn-vip-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">No messages received yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $messages->links() }}
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

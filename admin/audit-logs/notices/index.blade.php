@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Notice Board Management" module="Notices" />

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-header">
            <h3>All Notices</h3>
            <a href="{{ route('admin.notices.create') }}" class="btn-vip btn-vip-primary btn-vip-sm">
                <i class="fas fa-plus"></i> New Notice
            </a>
        </div>
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip">
                    <thead>
                        <tr><th>Title</th><th>Category</th><th>Status</th><th>Posted On</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($notices as $notice)
                            <tr>
                                <td>{{ $notice->title }}</td>
                                <td>{{ $notice->category }}</td>
                                <td>
                                    <span class="badge-vip {{ $notice->is_active ? 'badge-vip-success' : 'badge-vip-secondary' }}">
                                        {{ $notice->is_active ? 'Active' : 'Disabled' }}
                                    </span>
                                </td>
                                <td>{{ $notice->created_at->format('d M Y') }}</td>
                                <td>
                                    @if ($notice->is_active)
                                        <form action="{{ route('admin.notices.disable', $notice) }}" method="POST" class="d-inline">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-danger btn-vip-sm">Disable</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $notices->links() }}
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

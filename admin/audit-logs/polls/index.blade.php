@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Poll Management" module="Polls" />

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-header">
            <h3>All Polls</h3>
            <a href="{{ route('admin.polls.create') }}" class="btn-vip btn-vip-primary btn-vip-sm">
                <i class="fas fa-plus"></i> New Poll
            </a>
        </div>
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip">
                    <thead>
                        <tr><th>Question</th><th>Total Votes</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($polls as $poll)
                            <tr>
                                <td>{{ $poll->question }}</td>
                                <td>{{ $poll->options->sum(fn($o) => $o->votes->count()) }}</td>
                                <td>
                                    <span class="badge-vip {{ $poll->is_active ? 'badge-vip-success' : 'badge-vip-secondary' }}">
                                        {{ $poll->is_active ? 'Active' : 'Closed' }}
                                    </span>
                                </td>
                                <td>
                                    @if ($poll->is_active)
                                        <form action="{{ route('admin.polls.close', $poll) }}" method="POST" class="d-inline">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-danger btn-vip-sm">Close</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $polls->links() }}
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

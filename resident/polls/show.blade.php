@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Poll" module="Polls" />

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-header">
            <h3>{{ $poll->question }}</h3>
        </div>
        <div class="panel-card-body">
            @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
            @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

            @php $totalVotes = $poll->options->sum(fn($o) => $o->votes->count()); @endphp

            @if ($userVote || $poll->isClosed())
                {{-- Show results --}}
                @foreach ($poll->options as $option)
                    @php
                        $count = $option->votes->count();
                        $pct = $totalVotes > 0 ? round(($count / $totalVotes) * 100) : 0;
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ $option->option_text }} @if($userVote && $userVote->poll_option_id == $option->id) <i class="fas fa-check text-success"></i> @endif</span>
                            <span class="fw-semibold">{{ $pct }}% ({{ $count }})</span>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 999px;">
                            <div class="progress-bar" style="width: {{ $pct }}%; background: linear-gradient(90deg, #4f46e5, #818cf8);"></div>
                        </div>
                    </div>
                @endforeach
            @else
                {{-- Show vote form --}}
                <form action="{{ route('resident.polls.vote', $poll->id) }}" method="POST">
                    @csrf
                    @foreach ($poll->options as $option)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="poll_option_id" id="opt{{ $option->id }}" value="{{ $option->id }}" required>
                            <label class="form-check-label" for="opt{{ $option->id }}">{{ $option->option_text }}</label>
                        </div>
                    @endforeach
                    <button type="submit" class="btn-vip btn-vip-primary mt-2">Submit Vote</button>
                </form>
            @endif
        </div>
        <div class="panel-card-footer">
            <a href="{{ route('resident.polls.index') }}" class="btn-vip btn-vip-secondary"><i class="fas fa-arrow-left"></i> Back to Polls</a>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

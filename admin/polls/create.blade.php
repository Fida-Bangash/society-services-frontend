@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="New Poll" module="Polls" />

    <div class="panel-card panel-card-accent-primary">
        <form action="{{ route('admin.polls.store') }}" method="POST">
            @csrf
            <div class="panel-card-body">
                <div class="form-section-vip">
                    <label class="form-label-vip">Question</label>
                    <input type="text" name="question" class="form-control-vip" value="{{ old('question') }}" required>
                    @error('question') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Closes On (optional)</label>
                    <input type="date" name="closes_at" class="form-control-vip" value="{{ old('closes_at') }}">
                </div>
                <div class="form-section-vip">
                    <label class="form-label-vip">Options (minimum 2)</label>
                    <div id="options-wrap">
                        <input type="text" name="options[]" class="form-control-vip mb-2" placeholder="Option 1" required>
                        <input type="text" name="options[]" class="form-control-vip mb-2" placeholder="Option 2" required>
                    </div>
                    <button type="button" id="add-option" class="btn-vip btn-vip-outline btn-vip-sm">+ Add Option</button>
                    @error('options') <span class="form-error-vip">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="panel-card-footer">
                <button type="submit" class="btn-vip btn-vip-primary">Create Poll</button>
                <a href="{{ route('admin.polls.index') }}" class="btn-vip btn-vip-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('add-option').addEventListener('click', function () {
        const wrap = document.getElementById('options-wrap');
        const count = wrap.querySelectorAll('input').length + 1;
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'options[]';
        input.className = 'form-control-vip mb-2';
        input.placeholder = 'Option ' + count;
        wrap.appendChild(input);
    });
</script>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

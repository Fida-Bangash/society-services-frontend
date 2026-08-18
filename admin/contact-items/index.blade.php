@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Contact Page — Info Cards" module="Contact Page" />

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3 d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.contact-items.create') }}" class="btn-vip btn-vip-primary btn-vip-sm">
            <i class="fas fa-plus"></i> Add Info Card
        </a>
        <a href="{{ route('admin.contact-settings.edit') }}" class="btn-vip btn-vip-secondary btn-vip-sm">
            <i class="fas fa-cog"></i> Page Settings (Hero / Form / Map / CTA)
        </a>
        <a href="{{ route('admin.contact-messages.index') }}" class="btn-vip btn-vip-secondary btn-vip-sm">
            <i class="fas fa-envelope"></i> Messages
        </a>
        <a href="{{ url('/contact') }}" target="_blank" class="btn-vip btn-vip-secondary btn-vip-sm">
            <i class="fas fa-eye"></i> Preview Contact Page
        </a>
    </div>

    <p class="text-muted small">Drag rows using the handle to reorder. Order is saved automatically.</p>

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table-vip" id="contact-items-table">
                    <thead>
                        <tr>
                            <th style="width:36px;"></th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Value</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="contact-items-body">
                        @forelse ($items as $item)
                            <tr data-id="{{ $item->id }}">
                                <td class="drag-handle" style="cursor:move;"><i class="fas fa-grip-vertical text-muted"></i></td>
                                <td><i class="fas {{ $item->icon }}"></i></td>
                                <td>{{ $item->title }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($item->value, 60) }}</td>
                                <td>
                                    @if ($item->is_active)
                                        <span class="badge-vip badge-vip-success">Active</span>
                                    @else
                                        <span class="badge-vip badge-vip-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.contact-items.edit', $item->id) }}" class="btn-vip btn-vip-info btn-vip-sm">Edit</a>
                                    @if ($item->is_active)
                                        <form action="{{ route('admin.contact-items.deactivate', $item->id) }}" method="POST" class="d-inline">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-secondary btn-vip-sm">Deactivate</button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.contact-items.activate', $item->id) }}" method="POST" class="d-inline">
                                            @csrf @method('PUT')
                                            <button class="btn-vip btn-vip-success btn-vip-sm">Activate</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.contact-items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this info card?');">
                                        @csrf @method('DELETE')
                                        <button class="btn-vip btn-vip-danger btn-vip-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">No info cards added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.2/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const body = document.getElementById('contact-items-body');
    if (!body || typeof Sortable === 'undefined') return;

    Sortable.create(body, {
        handle: '.drag-handle',
        animation: 150,
        onEnd: function () {
            const order = Array.from(body.querySelectorAll('tr[data-id]')).map(tr => tr.dataset.id);
            fetch('{{ route('admin.contact-items.reorder') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ order }),
            });
        },
    });
});
</script>
@endpush
@endsection

@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Emergency & Safety Page" module="Emergency Page Content" />
    
    <div class="panel-card panel-card-accent-danger mb-3">
        <div class="panel-card-body">
            <p class="mb-2">
                This screen manages every repeatable block on the public
                <a href="{{ url('/emergency') }}" target="_blank">Emergency &amp; Safety</a> page: the hero quick-contact
                buttons, the emergency alert card, siren instructions, the siren "what to do" card and the safety
                procedure cards.
            </p>
            <p class="mb-0 text-muted small">
                Page headings/kickers/paragraphs and the "Important contacts" directory are managed elsewhere —
                see <a href="{{ route('admin.site-settings.edit') }}">Website Content</a> for text and
                <a href="{{ route('admin.emergency-directory.index') }}">Emergency Contact Directory</a> for contacts.
            </p>
        </div>
    </div>

    @foreach ($sections as $key => $label)
        @php $sectionItems = $items->get($key, collect()); @endphp
        <div class="panel-card panel-card-accent-danger mb-4">
            <div class="panel-card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">{{ $label }}</h5>
                    <a href="{{ route('admin.emergency-page.create', ['section' => $key]) }}" class="btn-vip btn-vip-primary btn-vip-sm">
                        <i class="fas fa-plus"></i> Add
                    </a>
                </div>

                @if ($sectionItems->isEmpty())
                    <p class="text-muted mb-0">No items yet. The public page will show nothing for this block until you add one.</p>
                @else
                    <form action="{{ route('admin.emergency-page.reorder') }}" method="POST">
                        @csrf
                        <input type="hidden" name="section" value="{{ $key }}">
                        <div class="table-responsive">
                            <table class="table-vip">
                                <thead>
                                    <tr>
                                        <th style="width:90px;">Order</th>
                                        <th>Icon</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Button</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sectionItems as $index => $item)
                                        <tr>
                                            <td>
                                                <input type="hidden" name="order[]" value="{{ $item->id }}">
                                                <input type="number" name="position[]" class="form-control-vip" style="width:70px;" value="{{ $item->sort_order }}">
                                            </td>
                                            <td>@if($item->icon)<i class="fas {{ $item->icon }}"></i> {{ $item->icon }}@endif</td>
                                            <td>{{ $item->title ?: '-' }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($item->description, 60) ?: '-' }}</td>
                                            <td>{{ $item->button_label ?: '-' }}</td>
                                            <td>
                                                @if ($item->is_active)
                                                    <span class="badge-vip badge-vip-success">Active</span>
                                                @else
                                                    <span class="badge-vip badge-vip-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="text-nowrap">
                                                <a href="{{ route('admin.emergency-page.edit', $item->id) }}" class="btn-vip btn-vip-info btn-vip-sm">Edit</a>
                                                <button type="submit" form="toggle-{{ $item->id }}" class="btn-vip btn-vip-secondary btn-vip-sm">
                                                    {{ $item->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                                <button type="submit" form="delete-{{ $item->id }}" class="btn-vip btn-vip-danger btn-vip-sm"
                                                        onclick="return confirm('Delete this item?')">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <button type="submit" class="btn-vip btn-vip-secondary btn-vip-sm mt-2">
                            <i class="fas fa-sort"></i> Save Order
                        </button>
                    </form>

                    @foreach ($sectionItems as $item)
                        <form id="toggle-{{ $item->id }}" action="{{ route('admin.emergency-page.toggle', $item->id) }}" method="POST" class="d-none">
                            @csrf @method('PUT')
                        </form>
                        <form id="delete-{{ $item->id }}" action="{{ route('admin.emergency-page.destroy', $item->id) }}" method="POST" class="d-none">
                            @csrf @method('DELETE')
                        </form>
                    @endforeach
                @endif
            </div>
        </div>
    @endforeach
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

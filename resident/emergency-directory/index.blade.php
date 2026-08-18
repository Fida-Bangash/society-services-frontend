@extends('layouts.app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Emergency Contact Directory" module="Emergency Directory" />

    @forelse ($contacts as $category => $items)
        <div class="panel-card panel-card-accent-danger">
            <div class="panel-card-header">
                <h5>{{ $category }}</h5>
            </div>
            <div class="panel-card-body p-0">
                <table class="table-vip table-vip-emergency mb-0">
                    <colgroup>
                        <col style="width: 60%;">
                        <col style="width: 40%;">
                    </colgroup>
                    <tbody>
                        @foreach ($items as $contact)
                            <tr>
                                <td>{{ $contact->name }}</td>
                                <td class="text-nowrap">
                                    <a href="tel:{{ $contact->phone }}" class="fw-semibold text-decoration-none">{{ $contact->phone }}</a>
                                    @if ($contact->alt_phone)
                                        / <a href="tel:{{ $contact->alt_phone }}" class="text-decoration-none">{{ $contact->alt_phone }}</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <p class="text-muted">No emergency contacts have been published yet.</p>
    @endforelse
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection
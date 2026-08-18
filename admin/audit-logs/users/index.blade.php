@extends('layouts.app')

@section('title', config('app.name') . ' | ' . ucwords($title))

@section('content')
<div class="admin-vip">

    @include('partials._select2Assests')
    @include('partials._datatableAssests')

    <x-content-header :title="$title" :module="$module" />

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-header">
            <h3>Search Users</h3>
            <a href="{{ route('admin.users.create') }}" class="btn-vip btn-vip-primary btn-vip-sm">
                <i class="fas fa-plus"></i> Add Record
            </a>
        </div>
        <div class="panel-card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="form-section-vip mb-0">
                        <label class="form-label-vip">Name</label>
                        <input type="text" name="name" id="name" placeholder="Name" class="form-control-vip" autocomplete="off" />
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-section-vip mb-0">
                        <label class="form-label-vip">Status</label>
                        <select name="status" id="status" class="form-control-vip select2" placeholder="Select Status">
                            <option value="">Select Status</option>
                            <option value="0">Inactive</option>
                            <option value="1">Active</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <a href="{{ route('admin.users.index') }}" class="btn-vip btn-vip-outline btn-vip-sm">
                        <i class="fas fa-redo"></i> Clear Search
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="panel-card panel-card-accent-info">
        <div class="panel-card-header">
            <h3>Listing</h3>
        </div>

        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-sm display nowrap" style="width:100%" id="user-table">
                    <thead>
                        <th>S.No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th width="100">Action</th>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    var oTable = $('#user-table').DataTable({
        lengthMenu: [
            [10, 25, 50, 100, 250, 500, -1],
            [10, 25, 50, 100, 250, 500, 'All'],
        ],
        processing: true,
        destroy: true,
        searching: true,
        serverSide: true,

        ajax: {
            url: "{!! route('admin.users.datatables') !!}",
            data: function(d) {
                d.status = $('#status').val();
                d.name = $('#name').val();
            }
        },
        dom: 'lBfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
        columns: [{
                data: 'id',
                name: 'id'
            },
            {
                data: 'name',
                name: 'name'
            },
            {
                data: 'email',
                name: 'email'
            },
            {
                data: 'role',
                name: 'role'
            },
            {
                data: 'status',
                name: 'status',
                render: function(data, type, full, meta) {
                    if (data == 'Enabled') {
                        return "<span class='badge-vip badge-vip-success'>" + data + "</span>";
                    } else {
                        return "<span class='badge-vip badge-vip-danger'>" + data + "</span>";
                    }
                }
            },
            {
                data: 'created_at',
                name: 'created_at'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ],
        order: [
            [0, 'asc']
        ],
    });

    $('#status').on('change', function(e) {
        oTable.draw();
        e.preventDefault();
    });

    $('#name').on('keyup', function(e) {
        oTable.draw();
        e.preventDefault();
    });

    $(document).ready(function() {
        $('.select2').select2();
    });
</script>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection

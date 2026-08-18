@extends('layouts.app')

@section('content')
<div class="admin-vip">

    <x-content-header title="Admin Dashboard" module="Dashboard" />

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mb-4">

        <div class="col">
            <div class="card h-100 border-0 shadow-sm stat-card stat-card-primary">
                <div class="card-body position-relative">
                    <i class="fas fa-city stat-card-icon"></i>
                    <p class="stat-card-label mb-1">Total Societies</p>
                    <h2 class="stat-card-value mb-0">{{ $stats['societies'] }}</h2>
                </div>
                <div class="stat-card-footer">
                    <a href="{{ route('admin.society.list') }}" class="stat-card-link">
                        View all <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 border-0 shadow-sm stat-card stat-card-info">
                <div class="card-body position-relative">
                    <i class="fas fa-cubes stat-card-icon"></i>
                    <p class="stat-card-label mb-1">Total Blocks</p>
                    <h2 class="stat-card-value mb-0">{{ $stats['blocks'] }}</h2>
                </div>
                <div class="stat-card-footer">
                    <a href="{{ route('admin.block.list') }}" class="stat-card-link">
                        View all <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 border-0 shadow-sm stat-card stat-card-warning">
                <div class="card-body position-relative">
                    <i class="fas fa-map stat-card-icon"></i>
                    <p class="stat-card-label mb-1">Total Plots</p>
                    <h2 class="stat-card-value mb-0">{{ $stats['plots'] }}</h2>
                </div>
                <div class="stat-card-footer">
                    <a href="{{ route('admin.plot.list') }}" class="stat-card-link">
                        View all <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 border-0 shadow-sm stat-card stat-card-success">
                <div class="card-body position-relative">
                    <i class="fas fa-home stat-card-icon"></i>
                    <p class="stat-card-label mb-1">Total Flats</p>
                    <h2 class="stat-card-value mb-0">{{ $stats['flats'] }}</h2>
                </div>
                <div class="stat-card-footer">
                    <a href="{{ route('admin.flat.list') }}" class="stat-card-link">
                        View all <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 border-0 shadow-sm stat-card stat-card-danger">
                <div class="card-body position-relative">
                    <i class="fas fa-hand-holding-usd stat-card-icon"></i>
                    <p class="stat-card-label mb-1">Outstanding Maintenance</p>
                    <h2 class="stat-card-value mb-0">{{ $stats['maintenance_outstanding'] }}</h2>
                </div>
                <div class="stat-card-footer">
                    <a href="{{ route('admin.maintenance-report.outstanding') }}" class="stat-card-link">
                        View report <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 border-0 shadow-sm stat-card stat-card-secondary">
                <div class="card-body position-relative">
                    <i class="fas fa-users stat-card-icon"></i>
                    <p class="stat-card-label mb-1">Total Users</p>
                    <h2 class="stat-card-value mb-0">{{ $stats['users'] }}</h2>
                </div>
                <div class="stat-card-footer">
                    <a href="{{ route('admin.users.list') }}" class="stat-card-link">
                        View all <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm quick-actions-card">
                <div class="card-header bg-transparent border-0 pt-3 pb-0">
                    <h5 class="card-title mb-0 fw-bold"><i class="fas fa-bolt me-2 text-warning"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-6 g-3 text-center">
                        <div class="col">
                            <a href="{{ route('admin.society.create') }}" class="quick-action-btn">
                                <span class="quick-action-icon quick-action-icon-primary">
                                    <i class="fas fa-city"></i>
                                </span>
                                <span class="quick-action-label">Add Society</span>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('admin.block.create') }}" class="quick-action-btn">
                                <span class="quick-action-icon quick-action-icon-info">
                                    <i class="fas fa-cubes"></i>
                                </span>
                                <span class="quick-action-label">Add Block</span>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('admin.plot.create') }}" class="quick-action-btn">
                                <span class="quick-action-icon quick-action-icon-warning">
                                    <i class="fas fa-map"></i>
                                </span>
                                <span class="quick-action-label">Add Plot</span>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('admin.flat.create') }}" class="quick-action-btn">
                                <span class="quick-action-icon quick-action-icon-success">
                                    <i class="fas fa-house-user"></i>
                                </span>
                                <span class="quick-action-label">Add Flat</span>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('admin.maintenance.create') }}" class="quick-action-btn">
                                <span class="quick-action-icon quick-action-icon-danger">
                                    <i class="fas fa-money-bill-wave"></i>
                                </span>
                                <span class="quick-action-label">Record Payment</span>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('admin.maintenance-report.grid') }}" class="quick-action-btn">
                                <span class="quick-action-icon quick-action-icon-secondary">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </span>
                                <span class="quick-action-label">Reports</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="panel-card panel-card-accent-primary">
                <div class="panel-card-header">
                    <h5>Recently Added Flats</h5>
                </div>
                <div class="panel-card-body p-0">
                    <div class="table-responsive">
                        <table class="table-vip">
                            <thead>
                                <tr>
                                    <th>Flat No</th>
                                    <th>Society</th>
                                    <th>Block</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentFlats as $flat)
                                    <tr>
                                        <td>{{ $flat->flat_no }}</td>
                                        <td>{{ $flat->society->name ?? '-' }}</td>
                                        <td>{{ $flat->block->name ?? '-' }}</td>
                                        <td>
                                            <span class="badge-vip {{ $flat->status ? 'badge-vip-success' : 'badge-vip-secondary' }}">
                                                {{ $flat->status ? 'Enabled' : 'Disabled' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary py-4">No flats added yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
<style>
    /* ---- Stat cards: flat top accent bar + faint ghost icon, no circular badge ---- */
    .stat-card {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .stat-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 .75rem 1.75rem rgba(15, 23, 42, .1) !important;
    }

    .stat-card .card-body {
        padding: 1.4rem 1.5rem 1.1rem;
    }

    .stat-card-icon {
        position: absolute;
        top: -6px;
        right: 4px;
        font-size: 3.75rem;
        opacity: .07;
    }

    .stat-card-label {
        font-size: .78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #6b7280;
    }

    .stat-card-value {
        font-size: 1.9rem;
        font-weight: 700;
        color: #1e293b;
    }

    .stat-card-footer {
        padding: 0 1.5rem 1.35rem;
    }

    .stat-card-link {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .4rem 1.05rem;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 700;
        text-decoration: none;
        letter-spacing: .01em;
        transition: background-color .2s ease, color .2s ease, box-shadow .2s ease;
    }

    .stat-card-link i {
        font-size: .72rem;
        transition: transform .2s ease;
    }

    .stat-card-link:hover i {
        transform: translateX(3px);
    }

    .stat-card-primary::before { background: linear-gradient(90deg, #4f46e5, #818cf8); }
    .stat-card-primary .stat-card-icon,
    .stat-card-primary .stat-card-value { color: #4f46e5; }
    .stat-card-primary .stat-card-link { background: rgba(79, 70, 229, .1); color: #4f46e5; }
    .stat-card-primary .stat-card-link:hover { background: #4f46e5; color: #fff; box-shadow: 0 .35rem .75rem rgba(79, 70, 229, .35); }

    .stat-card-info::before { background: linear-gradient(90deg, #0ea5e9, #38bdf8); }
    .stat-card-info .stat-card-icon,
    .stat-card-info .stat-card-value { color: #0ea5e9; }
    .stat-card-info .stat-card-link { background: rgba(14, 165, 233, .1); color: #0ea5e9; }
    .stat-card-info .stat-card-link:hover { background: #0ea5e9; color: #fff; box-shadow: 0 .35rem .75rem rgba(14, 165, 233, .35); }

    .stat-card-warning::before { background: linear-gradient(90deg, #d97706, #fbbf24); }
    .stat-card-warning .stat-card-icon,
    .stat-card-warning .stat-card-value { color: #d97706; }
    .stat-card-warning .stat-card-link { background: rgba(217, 119, 6, .1); color: #d97706; }
    .stat-card-warning .stat-card-link:hover { background: #d97706; color: #fff; box-shadow: 0 .35rem .75rem rgba(217, 119, 6, .35); }

    .stat-card-success::before { background: linear-gradient(90deg, #16a34a, #4ade80); }
    .stat-card-success .stat-card-icon,
    .stat-card-success .stat-card-value { color: #16a34a; }
    .stat-card-success .stat-card-link { background: rgba(22, 163, 74, .1); color: #16a34a; }
    .stat-card-success .stat-card-link:hover { background: #16a34a; color: #fff; box-shadow: 0 .35rem .75rem rgba(22, 163, 74, .35); }

    .stat-card-danger::before { background: linear-gradient(90deg, #dc2626, #f87171); }
    .stat-card-danger .stat-card-icon,
    .stat-card-danger .stat-card-value { color: #dc2626; }
    .stat-card-danger .stat-card-link { background: rgba(220, 38, 38, .1); color: #dc2626; }
    .stat-card-danger .stat-card-link:hover { background: #dc2626; color: #fff; box-shadow: 0 .35rem .75rem rgba(220, 38, 38, .35); }

    .stat-card-secondary::before { background: linear-gradient(90deg, #475569, #94a3b8); }
    .stat-card-secondary .stat-card-icon,
    .stat-card-secondary .stat-card-value { color: #475569; }
    .stat-card-secondary .stat-card-link { background: rgba(71, 85, 105, .1); color: #475569; }
    .stat-card-secondary .stat-card-link:hover { background: #475569; color: #fff; box-shadow: 0 .35rem .75rem rgba(71, 85, 105, .35); }

    /* ---- Quick actions: square icon tiles, no circles ---- */
    .quick-actions-card {
        border-radius: 16px;
    }

    .quick-action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: .6rem;
        padding: 1.35rem .5rem;
        border-radius: 14px;
        background: #f8f9fc;
        border: 1px solid rgba(15, 23, 42, .05);
        text-decoration: none;
        color: #1e293b;
        transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease;
    }

    .quick-action-btn:hover {
        transform: translateY(-3px);
        background: #fff;
        box-shadow: 0 .5rem 1.1rem rgba(15, 23, 42, .08);
        color: #1e293b;
    }

    .quick-action-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .quick-action-icon-primary   { background-color: rgba(79, 70, 229, .1) !important; color: #4f46e5 !important; }
    .quick-action-icon-info      { background-color: rgba(14, 165, 233, .1) !important; color: #0ea5e9 !important; }
    .quick-action-icon-warning   { background-color: rgba(217, 119, 6, .1) !important; color: #d97706 !important; }
    .quick-action-icon-success   { background-color: rgba(22, 163, 74, .1) !important; color: #16a34a !important; }
    .quick-action-icon-danger    { background-color: rgba(220, 38, 38, .1) !important; color: #dc2626 !important; }
    .quick-action-icon-secondary { background-color: rgba(71, 85, 105, .1) !important; color: #475569 !important; }

    .quick-action-label {
        font-size: .8rem;
        font-weight: 600;
    }
</style>
@endpush

@endsection

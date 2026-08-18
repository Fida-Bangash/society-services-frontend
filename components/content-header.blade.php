<div>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pb-3 mb-4 page-header">
        <h4 class="mb-0 fw-bold text-dark">{{ ucfirst($title) }}</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 page-breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}">
                        <i class="fas fa-home fa-sm"></i>
                        <span>Home</span>
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ $module }}</li>
            </ol>
        </nav>
    </div>
</div>

@once
    @push('page_css')
        <style>
            .page-header {
                border-bottom: 1px solid rgba(15, 23, 42, .08);
            }

            .page-header h4 {
                letter-spacing: -0.01em;
            }

            .page-breadcrumb {
                --bs-breadcrumb-divider: '\203A';
                display: inline-flex;
                align-items: center;
                background-color: #fff !important;
                border: 1px solid rgba(15, 23, 42, .08);
                box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
                padding: .4rem 1rem;
                border-radius: 999px;
            }

            .page-breadcrumb .breadcrumb-item {
                font-size: .82rem;
                display: flex;
                align-items: center;
            }

            .page-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
                color: #cbd5e1;
                font-weight: 700;
                padding-right: .6rem;
            }

            .page-breadcrumb .breadcrumb-item a {
                display: inline-flex;
                align-items: center;
                gap: .35rem;
                color: #64748b !important;
                text-decoration: none;
                font-weight: 500;
                transition: color .15s ease;
            }

            .page-breadcrumb .breadcrumb-item a:hover {
                color: #4f46e5 !important;
            }

            .page-breadcrumb .breadcrumb-item.active {
                color: #4f46e5 !important;
                font-weight: 700;
            }
        </style>
    @endpush
@endonce
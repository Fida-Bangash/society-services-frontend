<nav class="nav navbar navbar-expand-lg navbar-light iq-navbar">
    <div class="container-fluid navbar-inner">
        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="navbar-brand d-lg-none">
            <h4 class="logo-title">Society ERP</h4>
        </a>

        <div class="sidebar-toggle" data-toggle="sidebar" data-active="true">
            <i class="icon">
                <svg width="20px" height="20px" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z" />
                </svg>
            </i>
        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto navbar-list mb-2 mb-lg-0">
                <li class="nav-item d-flex align-items-center me-3">
                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#emergencySirenModal" title="Trigger Emergency Alert">
                        <i class="fas fa-bell"></i> <span class="d-none d-md-inline">Emergency</span>
                    </button>
                </li>
                @php
                    $authUser = auth()->user();
                    $userDashboardRoute = $authUser->dashboardRoute();
                    $userProfileRoute = $authUser->profileRoute();
                @endphp
                <li class="nav-item dropdown">
                    <a class="nav-link py-0 d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ $authUser->profile_photo ? asset('storage/'.$authUser->profile_photo) : asset('images/avatars/01.png') }}" alt="User" class="img-fluid avatar avatar-50 avatar-rounded">
                        <div class="caption ms-3 d-none d-md-block">
                            <h6 class="mb-0 caption-title">{{ $authUser->name }}</h6>
                            <p class="mb-0 caption-sub-title text-capitalize">{{ $authUser->roleLabel() }}</p>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li class="px-3 py-2 d-md-none">
                            <h6 class="mb-0">{{ $authUser->name }}</h6>
                            <small class="text-muted text-capitalize">{{ $authUser->roleLabel() }}</small>
                        </li>
                        <li class="d-md-none"><hr class="dropdown-divider"></li>

                        @if ($userDashboardRoute && Route::has($userDashboardRoute) && !request()->routeIs($userDashboardRoute))
                            <li>
                                <a class="dropdown-item" href="{{ route($userDashboardRoute) }}">
                                    <i class="fas fa-tachometer-alt me-2"></i>{{ __('Dashboard') }}
                                </a>
                            </li>
                        @endif

                        @if ($userProfileRoute && Route::has($userProfileRoute))
                            <li>
                                <a class="dropdown-item" href="{{ route($userProfileRoute) }}">
                                    <i class="fas fa-user me-2"></i>{{ __('Profile') }}
                                </a>
                            </li>
                        @endif

                        <li>
                            <a class="dropdown-item" href="{{ url('/') }}">
                                <i class="fas fa-globe me-2"></i>{{ __('Website') }}
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a href="javascript:void(0)" class="dropdown-item" onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="fas fa-sign-out-alt me-2"></i>{{ __('Log out') }}
                                </a>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<aside class="sidebar sidebar-default navs-rounded-all">
    <div class="sidebar-header d-flex align-items-center justify-content-start">
        <a href="{{ route('guard.dashboard') }}" class="navbar-brand">
            <img src="{{ asset('images/ag-logo-small.png') }}" alt="Society ERP" class="img-fluid" style="height:30px;width:30px;object-fit:cover;border-radius:6px;">
            <h4 class="logo-title">Gate Terminal</h4>
        </a>
        <div class="sidebar-toggle" data-toggle="sidebar" data-active="true">
            <i class="icon">
                <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.25 12.2744L19.25 12.2744" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.2998 18.2988L4.2498 12.2748L10.2998 6.24976" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </i>
        </div>
    </div>
    <div class="sidebar-body pt-0 data-scrollbar">
        <div class="sidebar-list" id="sidebar">
            <ul class="navbar-nav iq-main-menu" id="sidebar-menu">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guard.dashboard') ? 'active' : '' }}" href="{{ route('guard.dashboard') }}">
                        <i class="icon"><i class="fas fa-tachometer-alt"></i></i>
                        <span class="item-name">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guard.visitor-logs.*') ? 'active' : '' }}" href="{{ route('guard.visitor-logs.index') }}">
                        <i class="icon"><i class="fas fa-walking"></i></i>
                        <span class="item-name">Walk-in Visitors</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guard.visitor-passes.*') ? 'active' : '' }}" href="{{ route('guard.visitor-passes.verify') }}">
                        <i class="icon"><i class="fas fa-qrcode"></i></i>
                        <span class="item-name">Verify Pass</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guard.staff-logs.*') ? 'active' : '' }}" href="{{ route('guard.staff-logs.index') }}">
                        <i class="icon"><i class="fas fa-user-hard-hat"></i></i>
                        <span class="item-name">Staff Entry</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
    <div class="sidebar-footer"></div>
</aside>
<ul class="navbar-nav iq-main-menu" id="sidebar-menu">

    <li class="nav-item">
        <a class="nav-link {{ url()->current() == route(auth()->user()->dashboardRoute()) ? 'active' : '' }}" aria-current="page" href="{{ route(auth()->user()->dashboardRoute()) }}">
            <i class="icon"><i class="fas fa-tachometer-alt"></i></i>
            <span class="item-name">Dashboard</span>
        </a>
    </li>

    @if(auth()->user()->role && auth()->user()->role->slug === 'maintenance-staff')
    <li class="nav-item">
        <a class="nav-link {{ Request::is('maintenance-staff/tickets*') ? 'active' : '' }}" href="{{ route('maintenance.tickets.index') }}">
            <i class="icon"><i class="fas fa-clipboard-list"></i></i>
            <span class="item-name">My Tickets</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Request::is('maintenance-staff/profile*') ? 'active' : '' }}" href="{{ route('maintenance.profile.edit') }}">
            <i class="icon"><i class="fas fa-user-cog"></i></i>
            <span class="item-name">My Profile</span>
        </a>
    </li>
    @endif

    @if(auth()->user()->role && auth()->user()->role->slug === 'resident')
    <li class="nav-item">
        <a class="nav-link {{ Request::is('resident/profile*') ? 'active' : '' }}" href="{{ route('resident.profile.edit') }}">
            <i class="icon"><i class="fas fa-user-circle"></i></i>
            <span class="item-name">My Profile</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Request::is('resident/flats*') ? 'active' : '' }}" href="{{ route('resident.flats.index') }}">
            <i class="icon"><i class="fas fa-building"></i></i>
            <span class="item-name">My Flats</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Request::is('resident/bills*') ? 'active' : '' }}" href="{{ route('resident.bills.index') }}">
            <i class="icon"><i class="fas fa-file-invoice-dollar"></i></i>
            <span class="item-name">My Bills</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Request::is('resident/complaints*') ? 'active' : '' }}" href="{{ route('resident.complaints.index') }}">
            <i class="icon"><i class="fas fa-exclamation-circle"></i></i>
            <span class="item-name">Complaints</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Request::is('resident/visitor-passes*') ? 'active' : '' }}" href="{{ route('resident.visitor-passes.index') }}">
            <i class="icon"><i class="fas fa-qrcode"></i></i>
            <span class="item-name">Visitor Pass</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Request::is('resident/amenities*') ? 'active' : '' }}" href="{{ route('resident.amenities.index') }}">
            <i class="icon"><i class="fas fa-swimming-pool"></i></i>
            <span class="item-name">Amenities</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Request::is('resident/notices*') ? 'active' : '' }}" href="{{ route('resident.notices.index') }}">
            <i class="icon"><i class="fas fa-bullhorn"></i></i>
            <span class="item-name">Notice Board</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Request::is('resident/polls*') ? 'active' : '' }}" href="{{ route('resident.polls.index') }}">
            <i class="icon"><i class="fas fa-poll"></i></i>
            <span class="item-name">Polls</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Request::is('resident/emergency-directory*') ? 'active' : '' }}" href="{{ route('resident.emergency-directory.index') }}">
            <i class="icon"><i class="fas fa-phone-alt"></i></i>
            <span class="item-name">Emergency Directory</span>
        </a>
    </li>
    @endif

    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('users'))
    <li class="nav-item">
        <a class="nav-link {{ Request::is('users/*') ? '' : 'collapsed' }}" data-bs-toggle="collapse" href="#sidebar-users" role="button" aria-expanded="{{ Request::is('users/*') ? 'true' : 'false' }}" aria-controls="sidebar-users">
            <i class="icon"><i class="fas fa-users"></i></i>
            <span class="item-name">Users</span>
            <i class="right-icon"><i class="fas fa-angle-left"></i></i>
        </a>
        <ul class="sub-nav collapse {{ Request::is('users/*') ? 'show' : '' }}" id="sidebar-users" data-bs-parent="#sidebar-menu">
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.users.create') ? 'active' : '' }}" href="{{ route('admin.users.create') }}">
                    <i class="sidenav-mini-icon"> A </i>
                    <span class="item-name">Add</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.users.list') ? 'active' : '' }}" href="{{ route('admin.users.list') }}">
                    <i class="sidenav-mini-icon"> L </i>
                    <span class="item-name">List</span>
                </a>
            </li>
        </ul>
    </li>
    @endif

    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('society'))
    <li class="nav-item">
        <a class="nav-link {{ Request::is('society/*') ? '' : 'collapsed' }}" data-bs-toggle="collapse" href="#sidebar-society" role="button" aria-expanded="{{ Request::is('society/*') ? 'true' : 'false' }}" aria-controls="sidebar-society">
            <i class="icon"><i class="fas fa-gopuram"></i></i>
            <span class="item-name">Societies</span>
            <i class="right-icon"><i class="fas fa-angle-left"></i></i>
        </a>
        <ul class="sub-nav collapse {{ Request::is('society/*') ? 'show' : '' }}" id="sidebar-society" data-bs-parent="#sidebar-menu">
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.society.create') ? 'active' : '' }}" href="{{ route('admin.society.create') }}">
                    <i class="sidenav-mini-icon"> A </i>
                    <span class="item-name">Add</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.society.list') ? 'active' : '' }}" href="{{ route('admin.society.list') }}">
                    <i class="sidenav-mini-icon"> L </i>
                    <span class="item-name">List</span>
                </a>
            </li>
        </ul>
    </li>
    @endif

    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('block'))
    <li class="nav-item">
        <a class="nav-link {{ Request::is('block/*') ? '' : 'collapsed' }}" data-bs-toggle="collapse" href="#sidebar-block" role="button" aria-expanded="{{ Request::is('block/*') ? 'true' : 'false' }}" aria-controls="sidebar-block">
            <i class="icon"><i class="fas fa-building"></i></i>
            <span class="item-name">Block</span>
            <i class="right-icon"><i class="fas fa-angle-left"></i></i>
        </a>
        <ul class="sub-nav collapse {{ Request::is('block/*') ? 'show' : '' }}" id="sidebar-block" data-bs-parent="#sidebar-menu">
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.block.create') ? 'active' : '' }}" href="{{ route('admin.block.create') }}">
                    <i class="sidenav-mini-icon"> A </i>
                    <span class="item-name">Add</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.block.list') ? 'active' : '' }}" href="{{ route('admin.block.list') }}">
                    <i class="sidenav-mini-icon"> L </i>
                    <span class="item-name">List</span>
                </a>
            </li>
        </ul>
    </li>
    @endif

    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('plot'))
    <li class="nav-item">
        <a class="nav-link {{ Request::is('plot/*') ? '' : 'collapsed' }}" data-bs-toggle="collapse" href="#sidebar-plot" role="button" aria-expanded="{{ Request::is('plot/*') ? 'true' : 'false' }}" aria-controls="sidebar-plot">
            <i class="icon"><i class="fas fa-map"></i></i>
            <span class="item-name">Plots</span>
            <i class="right-icon"><i class="fas fa-angle-left"></i></i>
        </a>
        <ul class="sub-nav collapse {{ Request::is('plot/*') ? 'show' : '' }}" id="sidebar-plot" data-bs-parent="#sidebar-menu">
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.plot.create') ? 'active' : '' }}" href="{{ route('admin.plot.create') }}">
                    <i class="sidenav-mini-icon"> A </i>
                    <span class="item-name">Add</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.plot.list') ? 'active' : '' }}" href="{{ route('admin.plot.list') }}">
                    <i class="sidenav-mini-icon"> L </i>
                    <span class="item-name">List</span>
                </a>
            </li>
        </ul>
    </li>
    @endif

    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('flat'))
    <li class="nav-item">
        <a class="nav-link {{ Request::is('flat/*') ? '' : 'collapsed' }}" data-bs-toggle="collapse" href="#sidebar-flat" role="button" aria-expanded="{{ Request::is('flat/*') ? 'true' : 'false' }}" aria-controls="sidebar-flat">
            <i class="icon"><i class="fas fa-house-user"></i></i>
            <span class="item-name">Flats</span>
            <i class="right-icon"><i class="fas fa-angle-left"></i></i>
        </a>
        <ul class="sub-nav collapse {{ Request::is('flat/*') ? 'show' : '' }}" id="sidebar-flat" data-bs-parent="#sidebar-menu">
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.flat.create') ? 'active' : '' }}" href="{{ route('admin.flat.create') }}">
                    <i class="sidenav-mini-icon"> A </i>
                    <span class="item-name">Add</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.flat.list') ? 'active' : '' }}" href="{{ route('admin.flat.list') }}">
                    <i class="sidenav-mini-icon"> L </i>
                    <span class="item-name">List</span>
                </a>
            </li>
        </ul>
    </li>
    @endif

    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('maintenance') || auth()->user()->hasPermission('maintenance-report'))
    <li class="nav-item">
        <a class="nav-link {{ Request::is('maintenance*') ? '' : 'collapsed' }}" data-bs-toggle="collapse" href="#sidebar-maintenance" role="button" aria-expanded="{{ Request::is('maintenance*') ? 'true' : 'false' }}" aria-controls="sidebar-maintenance">
            <i class="icon"><i class="fas fa-hand-holding-usd"></i></i>
            <span class="item-name">Maintenance</span>
            <i class="right-icon"><i class="fas fa-angle-left"></i></i>
        </a>
        <ul class="sub-nav collapse {{ Request::is('maintenance*') ? 'show' : '' }}" id="sidebar-maintenance" data-bs-parent="#sidebar-menu">
            @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('maintenance'))
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.maintenance.create') ? 'active' : '' }}" href="{{ route('admin.maintenance.create') }}">
                    <i class="sidenav-mini-icon"> A </i>
                    <span class="item-name">Add</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.maintenance.list') ? 'active' : '' }}" href="{{ route('admin.maintenance.list') }}">
                    <i class="sidenav-mini-icon"> L </i>
                    <span class="item-name">List</span>
                </a>
            </li>
            @endif
            @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('maintenance-report'))
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.maintenance-report.grid') ? 'active' : '' }}" href="{{ route('admin.maintenance-report.grid') }}">
                    <i class="sidenav-mini-icon"> G </i>
                    <span class="item-name">Record (Grid)</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == route('admin.maintenance-report.outstanding') ? 'active' : '' }}" href="{{ route('admin.maintenance-report.outstanding') }}">
                    <i class="sidenav-mini-icon"> O </i>
                    <span class="item-name">Outstanding (Summary)</span>
                </a>
            </li>
            @endif
        </ul>
    </li>

    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('helpdesk'))
    <li class="nav-item">
        <a class="nav-link {{ url()->current() == route('admin.complaints.sla') ? 'active' : '' }}" href="{{ route('admin.complaints.sla') }}">
            <i class="icon"><i class="fas fa-headset"></i></i>
            <span class="item-name">Helpdesk / Complaints</span>
        </a>
    </li>
    @endif
    @endif

    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('amenity'))
    <li class="nav-item">
        <a class="nav-link {{ Request::is('admin/amenities*') ? 'active' : '' }}" href="{{ route('admin.amenities.index') }}">
            <i class="icon"><i class="fas fa-swimming-pool"></i></i>
            <span class="item-name">Amenities</span>
        </a>
    </li>
    @endif

    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('notice'))
    <li class="nav-item">
        <a class="nav-link {{ Request::is('admin/notices*') ? 'active' : '' }}" href="{{ route('admin.notices.index') }}">
            <i class="icon"><i class="fas fa-bullhorn"></i></i>
            <span class="item-name">Notice Board</span>
        </a>
    </li>
    @endif

    @if(auth()->user()->isAdmin())
    <li class="nav-item">
        <a class="nav-link {{ Request::is('permissions/*') ? 'active' : '' }}" href="{{ route('admin.permissions.list') }}">
            <i class="icon"><i class="fas fa-user-shield"></i></i>
            <span class="item-name">Permissions</span>
        </a>
    </li>
    @endif

    @if(auth()->user()->isAdmin())
    <li class="nav-item">
        <a class="nav-link {{ url()->current() == route('emergency-alerts.log') ? 'active' : '' }}" href="{{ route('emergency-alerts.log') }}">
            <i class="icon"><i class="fas fa-bell"></i></i>
            <span class="item-name">Emergency Alert Log</span>
        </a>
    </li>
    @endif

    @if(auth()->user()->isAdmin())
    <li class="nav-item">
        <a class="nav-link {{ Request::is('admin/polls*') ? 'active' : '' }}" href="{{ route('admin.polls.index') }}">
            <i class="icon"><i class="fas fa-poll"></i></i>
            <span class="item-name">Polls</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Request::is('admin/emergency-directory*') ? 'active' : '' }}" href="{{ route('admin.emergency-directory.index') }}">
            <i class="icon"><i class="fas fa-address-book"></i></i>
            <span class="item-name">Emergency Directory</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Request::is('admin/emergency-page*') ? 'active' : '' }}" href="{{ route('admin.emergency-page.index') }}">
            <i class="icon"><i class="fas fa-shield-alt"></i></i>
            <span class="item-name">Emergency & Safety Page</span>
        </a>
    </li>
    @endif

    @if(auth()->user()->isAdmin())
    <li class="nav-item">
        <a class="nav-link {{ url()->current() == route('admin.site-settings.edit') ? 'active' : '' }}" href="{{ route('admin.site-settings.edit') }}">
            <i class="icon"><i class="fas fa-globe"></i></i>
            <span class="item-name">Website Content</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Request::is('admin/contact-items*') || Request::is('admin/contact-settings*') || Request::is('admin/contact-messages*') ? 'active' : '' }}" href="{{ route('admin.contact-items.index') }}">
            <i class="icon"><i class="fas fa-address-book"></i></i>
            <span class="item-name">Contact Page</span>
        </a>
    </li>
    @endif

</ul>
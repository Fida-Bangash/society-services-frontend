<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', config('app.name'))</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css" integrity="sha512-1PKOgIY59xJ8Co8+NE6FZ+LOAZKjy+KY8iq0G4B3CyeY6wYHN3yt9PW0XpSriVlkMXe40PTKnXrLnZ9+fkDaog==" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ URL::asset('css/accessibility.css') }}" />

    <style>
        body {
            background: #f4f6f9;
        }

        .gate-header {
            background: #1a3d7c;
            color: #fff;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .gate-header h4 {
            margin: 0;
            font-size: 1.4rem;
        }

        .gate-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 16px;
        }

        .gate-nav a {
            flex: 1 1 150px;
            text-align: center;
            background: #fff;
            border: 1px solid #d7dde5;
            border-radius: 10px;
            padding: 18px 10px;
            font-size: 1.1rem;
            font-weight: 600;
            color: #1a3d7c;
        }

        .gate-nav a.active,
        .gate-nav a:hover {
            background: #1a3d7c;
            color: #fff;
        }

        .gate-content {
            padding: 16px;
        }

        .gate-logout {
            color: #fff;
            font-size: 1rem;
        }
    </style>

    @stack('page_css')
</head>

<body>
    <div class="gate-header">
        <h4><i class="fas fa-shield-alt"></i> {{ config('app.name') }} &mdash; Gate Terminal</h4>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light gate-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>

    <nav class="gate-nav">
        <a href="{{ route('guard.dashboard') }}" class="{{ request()->routeIs('guard.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i><br>Dashboard
        </a>
        <a href="{{ route('guard.visitor-logs.index') }}" class="{{ request()->routeIs('guard.visitor-logs.*') ? 'active' : '' }}">
            <i class="fas fa-walking"></i><br>Walk-in Visitors
        </a>
        <a href="{{ route('guard.visitor-passes.verify') }}" class="{{ request()->routeIs('guard.visitor-passes.*') ? 'active' : '' }}">
            <i class="fas fa-qrcode"></i><br>Verify Pass
        </a>
        <a href="{{ route('guard.staff-logs.index') }}" class="{{ request()->routeIs('guard.staff-logs.*') ? 'active' : '' }}">
            <i class="fas fa-user-hard-hat"></i><br>Staff Entry
        </a>
    </nav>

    <div class="gate-content">
        @if (session('success'))
        <x-alert type="success" :message="session('success')" />
        @endif
        @if (session('warning'))
        <x-alert type="warning" :message="session('warning')" />
        @endif
        @if (session('error'))
        <x-alert type="error" :message="session('error')" />
        @endif

        @yield('content')
    </div>

    @stack('page_js')
</body>

</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ config('app.name') }} | Sign In</title>

    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css"
          integrity="sha512-1PKOgIY59xJ8Co8+NE6FZ+LOAZKjy+KY8iq0G4B3CyeY6wYHN3yt9PW0XpSriVlkMXe40PTKnXrLnZ9+fkDaog=="
          crossorigin="anonymous"/>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">

    <style>
        html, body {
            height: 100%;
        }

        body.vip-auth-page {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            background:
                radial-gradient(circle at 15% 20%, rgba(251, 191, 36, .10), transparent 40%),
                linear-gradient(135deg, #312e81 0%, #4338ca 45%, #4f46e5 100%);
            background-attachment: fixed;
            position: relative;
            overflow-x: hidden;
        }

        body.vip-auth-page::before,
        body.vip-auth-page::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        body.vip-auth-page::before {
            width: 460px;
            height: 460px;
            top: -140px;
            right: -120px;
            background: radial-gradient(circle at 30% 30%, rgba(251, 191, 36, .28), transparent 70%);
        }

        body.vip-auth-page::after {
            width: 380px;
            height: 380px;
            bottom: -160px;
            left: -110px;
            background: radial-gradient(circle at 70% 70%, rgba(14, 165, 233, .35), transparent 70%);
        }

        .vip-crown-scatter {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            opacity: .12;
            color: #fff;
            font-size: 1.4rem;
        }

        .vip-crown-scatter i {
            position: absolute;
        }

        .vip-crown-scatter i:nth-child(1) { top: 8%; left: 10%; transform: rotate(-12deg); font-size: 1.1rem; }
        .vip-crown-scatter i:nth-child(2) { top: 18%; right: 14%; transform: rotate(10deg); font-size: 1.6rem; }
        .vip-crown-scatter i:nth-child(3) { bottom: 14%; left: 16%; transform: rotate(8deg); font-size: 1.3rem; }
        .vip-crown-scatter i:nth-child(4) { bottom: 22%; right: 10%; transform: rotate(-15deg); font-size: 1rem; }

        .vip-auth-wrap {
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
        }

        .vip-auth-brand {
            text-align: center;
            margin-bottom: 1.75rem;
            position: relative;
            z-index: 1;
        }

        .vip-badge-ribbon {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #78350f;
            font-size: .66rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: .28rem .75rem;
            border-radius: 999px;
            box-shadow: 0 .3rem .7rem rgba(245, 158, 11, .35);
            margin-bottom: .9rem;
        }

        .vip-auth-brand .vip-auth-logo-badge {
            width: 66px;
            height: 66px;
            border-radius: 18px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(251, 191, 36, .45);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
            color: #fbbf24;
            margin-bottom: .9rem;
            backdrop-filter: blur(6px);
            box-shadow: 0 .6rem 1.4rem rgba(0, 0, 0, .18), inset 0 0 0 1px rgba(255, 255, 255, .06);
        }

        .vip-auth-brand a {
            display: block;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -.01em;
            color: #fff;
            text-decoration: none;
        }

        .vip-auth-brand p {
            margin: .35rem 0 0;
            color: rgba(255, 255, 255, .75);
            font-size: .85rem;
            font-weight: 500;
        }

        .vip-auth-card {
            background: #fff;
            border-radius: 22px;
            box-shadow: 0 2rem 4rem rgba(15, 23, 42, .35), 0 0 0 1px rgba(251, 191, 36, .18);
            overflow: hidden;
            position: relative;
            z-index: 1;
        }

        .vip-auth-card-accent {
            height: 5px;
            background: linear-gradient(90deg, #f59e0b, #4f46e5, #818cf8, #0ea5e9);
        }

        .vip-auth-card-body {
            padding: 2.25rem 2rem 2rem;
        }

        .vip-auth-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #1e293b;
            margin: 0 0 .3rem;
            letter-spacing: -.01em;
        }

        .vip-auth-subtitle {
            font-size: .85rem;
            color: #64748b;
            margin: 0 0 1.75rem;
        }

        .vip-input-group {
            margin-bottom: 1.15rem;
        }

        .vip-input-icon-wrap {
            position: relative;
        }

        .vip-input-icon-wrap .vip-input-icon {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: .9rem;
            pointer-events: none;
        }

        .vip-input-icon-wrap .form-control-vip {
            padding-left: 2.75rem;
        }

        .vip-input-icon-wrap .vip-toggle-password {
            position: absolute;
            top: 50%;
            right: .9rem;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: .88rem;
            cursor: pointer;
            background: none;
            border: 0;
            padding: .25rem;
        }

        .vip-input-icon-wrap .vip-toggle-password:hover {
            color: #4f46e5;
        }

        .vip-auth-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: .5rem;
        }

        .vip-remember {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .82rem;
            color: #475569;
            font-weight: 500;
            cursor: pointer;
            user-select: none;
        }

        .vip-remember input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #4f46e5;
            cursor: pointer;
        }

        .vip-forgot-link {
            font-size: .82rem;
            font-weight: 600;
            color: #4f46e5;
            text-decoration: none;
        }

        .vip-forgot-link:hover {
            color: #4338ca;
            text-decoration: underline;
        }

        .vip-btn-submit {
            width: 100%;
            justify-content: center;
            padding: .8rem 1.3rem;
            font-size: .92rem;
            font-weight: 700;
            background: linear-gradient(135deg, #4f46e5, #4338ca);
            position: relative;
            box-shadow: 0 .5rem 1.2rem rgba(79, 70, 229, .35);
        }

        .vip-btn-submit:hover {
            box-shadow: 0 .6rem 1.5rem rgba(79, 70, 229, .45), 0 0 0 3px rgba(251, 191, 36, .25);
            transform: translateY(-2px);
        }

        .vip-auth-divider {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin: 1.6rem 0 1.4rem;
            color: #94a3b8;
            font-size: .74rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .vip-auth-divider::before,
        .vip-auth-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        .vip-auth-footer-link {
            text-align: center;
            font-size: .85rem;
            color: #64748b;
        }

        .vip-auth-footer-link a {
            color: #4f46e5;
            font-weight: 700;
            text-decoration: none;
        }

        .vip-auth-footer-link a:hover {
            text-decoration: underline;
        }

        .vip-page-footer-note {
            text-align: center;
            margin-top: 1.5rem;
            color: rgba(255, 255, 255, .65);
            font-size: .76rem;
        }
    </style>
</head>
<body class="admin-vip vip-auth-page">

<div class="vip-crown-scatter">
    <i class="fas fa-crown"></i>
    <i class="fas fa-gem"></i>
    <i class="fas fa-crown"></i>
    <i class="fas fa-gem"></i>
</div>

<div class="vip-auth-wrap">

    <div class="vip-auth-brand">
       
        <div class="vip-auth-logo-badge">
            <i class="fas fa-building"></i>
        </div>
        <a href="{{ url('/home') }}">{{ config('app.name') }}</a>
        <p>Society Accounting Management System</p>
    </div>

    <div class="vip-auth-card">
        <div class="vip-auth-card-accent"></div>
        <div class="vip-auth-card-body">

            <p class="vip-auth-title">Welcome back <i style="color:#f59e0b; font-size:.85rem;"></i></p>
            <p class="vip-auth-subtitle">Sign in to continue to your VIP dashboard</p>

            @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))
                <div class="alert alert-danger" style="border-radius:10px; font-size:.82rem;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="post" action="{{ url('/login') }}">
                @csrf

                <div class="vip-input-group">
                    <label class="form-label-vip">Email address</label>
                    <div class="vip-input-icon-wrap">
                        <span class="vip-input-icon"><i class="fas fa-envelope"></i></span>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="you@example.com"
                               autofocus
                               class="form-control-vip @error('email') is-invalid @enderror">
                    </div>
                    @error('email')
                    <span class="form-error-vip">{{ $message }}</span>
                    @enderror
                </div>

                <div class="vip-input-group">
                    <label class="form-label-vip">Password</label>
                    <div class="vip-input-icon-wrap">
                        <span class="vip-input-icon"><i class="fas fa-lock"></i></span>
                        <input type="password"
                               name="password"
                               id="vip-login-password"
                               placeholder="Enter your password"
                               class="form-control-vip @error('password') is-invalid @enderror">
                        <button type="button" class="vip-toggle-password" data-target="vip-login-password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                    <span class="form-error-vip">{{ $message }}</span>
                    @enderror
                </div>

                <div class="vip-auth-row">
                    <label class="vip-remember">
                        <input type="checkbox" id="remember" name="remember">
                        Remember me
                    </label>
                    <a href="{{ route('password.request') }}" class="vip-forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="btn-vip btn-vip-primary vip-btn-submit">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div class="vip-auth-divider">New here</div>

            <p class="vip-auth-footer-link">
                Don't have an account? <a href="{{ route('register') }}">Register a new membership</a>
            </p>

        </div>
    </div>

    <p class="vip-page-footer-note">
        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </p>

</div>

<script>
    document.querySelectorAll('.vip-toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = document.getElementById(btn.getAttribute('data-target'));
            var icon = btn.querySelector('i');
            if (target.type === 'password') {
                target.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                target.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
</script>

</body>
</html>
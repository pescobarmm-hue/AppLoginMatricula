<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        /* ── Reset & base ─────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            margin: 0;
        }

        /* ── Navbar ───────────────────────────────────── */
        .app-navbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 1.5rem;
            height: 58px;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .app-navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }
        .navbar-brand {
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .navbar-brand-dot {
            width: 8px;
            height: 8px;
            background: #4F46E5;
            border-radius: 50%;
        }
        .navbar-links {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .navbar-links .nav-link {
            font-size: 13.5px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 8px;
            transition: background .15s, color .15s;
        }
        .navbar-links .nav-link:hover {
            background: #f1f5f9;
            color: #0f172a;
        }
        .navbar-links .nav-link.active {
            background: #eef2ff;
            color: #4F46E5;
        }
        /* Dropdown usuario */
        .user-dropdown { position: relative; }
        .user-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13.5px;
            font-weight: 500;
            color: #0f172a;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: transparent;
            transition: background .15s;
        }
        .user-dropdown-toggle:hover { background: #f8fafc; }
        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #4F46E5;
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
        }
        .dropdown-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 6px);
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 4px;
            min-width: 160px;
            box-shadow: 0 8px 24px rgba(0,0,0,.1);
            display: none;
        }
        .user-dropdown:hover .dropdown-menu,
        .user-dropdown:focus-within .dropdown-menu { display: block; }
        .dropdown-item {
            display: block;
            padding: 8px 12px;
            font-size: 13px;
            color: #374151;
            text-decoration: none;
            border-radius: 7px;
            transition: background .12s;
        }
        .dropdown-item:hover { background: #f1f5f9; }
        .dropdown-item.danger { color: #dc2626; }
        .dropdown-item.danger:hover { background: #fef2f2; }

        /* ── Auth pages ───────────────────────────────── */
        .auth-wrapper {
            min-height: calc(100vh - 58px);
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #0f172a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .auth-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 2.5rem 2.5rem 2rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 60px rgba(0,0,0,.35);
        }
        .auth-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: center;
            margin-bottom: 2rem;
        }
        .auth-brand-icon {
            width: 36px;
            height: 36px;
            background: #4F46E5;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-brand-name {
            font-size: 18px;
            font-weight: 600;
            color: #0f172a;
            letter-spacing: -0.3px;
        }
        .auth-title {
            font-size: 22px;
            font-weight: 600;
            color: #0f172a;
            text-align: center;
            margin: 0 0 4px;
        }
        .auth-subtitle {
            font-size: 13px;
            color: #64748b;
            text-align: center;
            margin: 0 0 1.75rem;
        }
        /* Google button */
        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 11px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
            font-size: 14px;
            font-weight: 500;
            color: #0f172a;
            text-decoration: none;
            cursor: pointer;
            transition: border-color .15s, background .15s;
            font-family: inherit;
        }
        .btn-google:hover {
            border-color: #c7d2fe;
            background: #f8f7ff;
            color: #0f172a;
        }
        .google-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }
        /* Divider */
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 1.25rem 0;
            font-size: 12px;
            color: #94a3b8;
        }
        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }
        /* Fields */
        .auth-field { margin-bottom: 1rem; }
        .auth-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 5px;
        }
        .auth-input {
            display: block;
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
            font-family: inherit;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
            background: #fff;
        }
        .auth-input:focus {
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79,70,229,.1);
        }
        .auth-input.is-invalid { border-color: #ef4444; }
        .auth-error {
            display: block;
            font-size: 12px;
            color: #ef4444;
            margin-top: 4px;
        }
        /* Remember + forgot */
        .auth-row-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }
        .auth-remember {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #374151;
            cursor: pointer;
        }
        .auth-remember input[type="checkbox"] { accent-color: #4F46E5; }
        .auth-forgot {
            font-size: 13px;
            color: #4F46E5;
            font-weight: 500;
            text-decoration: none;
        }
        .auth-forgot:hover { text-decoration: underline; }
        /* Submit */
        .btn-submit {
            display: block;
            width: 100%;
            padding: 12px;
            background: #4F46E5;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            letter-spacing: .2px;
            transition: background .15s;
        }
        .btn-submit:hover { background: #4338ca; }
        /* Footer link */
        .auth-footer {
            margin-top: 1.25rem;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }
        .auth-footer a {
            color: #4F46E5;
            font-weight: 500;
            text-decoration: none;
        }
        .auth-footer a:hover { text-decoration: underline; }

        /* ── Main content pages ───────────────────────── */
        main.py-4 { padding: 2rem 1rem; }
    </style>
</head>
<body>
    <div id="app">
        <nav class="app-navbar">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <span class="navbar-brand-dot"></span>
                    {{ config('app.name', 'Laravel') }}
                </a>

                <ul class="navbar-links">
                    @guest
                        @if (Route::has('login'))
                            <li>
                                <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                                   href="{{ route('login') }}">
                                    {{ __('Iniciar sesión') }}
                                </a>
                            </li>
                        @endif
                        @if (Route::has('register'))
                            <li>
                                <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}"
                                   href="{{ route('register') }}">
                                    {{ __('Registrarse') }}
                                </a>
                            </li>
                        @endif
                    @else
                        <li class="user-dropdown">
                            <button class="user-dropdown-toggle" aria-haspopup="true">
                                <div class="user-avatar" aria-hidden="true">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                                {{ Auth::user()->name }}
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true">
                                    <path d="M3 4.5L6 7.5L9 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item danger" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('Cerrar sesión') }}
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>
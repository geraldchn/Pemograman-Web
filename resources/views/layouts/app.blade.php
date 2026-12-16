<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no">
    <meta name="msapplication-tap-highlight" content="no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Techcare')</title>
    <script>
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');
    </script>

    <link rel="icon" type="image/png" href="{{ asset('images/logo/favicon.png') }}">
    <link href="{{ asset('architectui/assets/styles/main.css') }}" rel="stylesheet">
    <link href="{{ asset('css/techcare-tokens.css') }}" rel="stylesheet">
    <link href="{{ asset('css/techcare-theme.css') }}" rel="stylesheet">
    <link href="{{ asset('css/techcare-laptop3d.css') }}" rel="stylesheet">
    @stack('styles')
    <style>
        [data-bs-theme="dark"] .app-main__outer {
            background: #14171a;
        }

        [data-bs-theme="dark"] .app-footer {
            background: #1b1f23 !important;
            color: #adb5bd;
        }

        [data-bs-theme="dark"] .card {
            background-color: #212529;
        }

        [data-bs-theme="dark"] .card-header {
            background-color: #2b3035 !important;
            color: #dee2e6;
        }

        [data-bs-theme="dark"] .app-page-title {
            background: transparent;
        }

        [data-bs-theme="dark"] .app-page-title,
        [data-bs-theme="dark"] .page-title-heading,
        [data-bs-theme="dark"] .widget-heading {
            color: #dee2e6;
        }

        [data-bs-theme="dark"] .table {
            --bs-table-color: #dee2e6;
        }
    </style>
    <link href="{{ asset('css/techcare-polish.css') }}" rel="stylesheet">
    <style>
        /* Perbaikan Modal Dark Theme */
        [data-bs-theme="dark"] .modal-content {
            background-color: #131720 !important;
            color: #f8fafc !important;
            border: 1px solid #2d3748 !important;
        }

        [data-bs-theme="dark"] .modal-header,
        [data-bs-theme="dark"] .modal-footer {
            background-color: #1a202c !important;
            border-color: #2d3748 !important;
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .modal-header .modal-title {
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .modal-header .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%) !important;
        }

        /* Perbaikan Kontras Tombol Edit Ulasan di Dark Theme */
        [data-bs-theme="dark"] .btn-outline-warning {
            color: #fbbf24 !important;
            border-color: #fbbf24 !important;
        }

        [data-bs-theme="dark"] .btn-outline-warning:hover {
            background-color: #fbbf24 !important;
            color: #111827 !important;
        }

        /* 1. Buat tulisan tombol di kolom tabel benar-benar di tengah */
        td .btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            padding-left: 1rem !important;
            padding-right: 1rem !important;
            text-indent: 0 !important;
        }

        td .btn i:empty,
        td .btn span:empty {
            display: none !important;
        }

        /* 2. Samakan ukuran kotak ke-3 (form hapus) dengan baris 1 & 2 */
        .btn-group {
            display: inline-flex !important;
            align-items: center !important;
            gap: 4px !important;
        }

        .btn-group form {
            display: inline-flex !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .btn-group .btn {
            width: 34px !important;
            height: 34px !important;
            padding: 0 !important;
            margin: 0 !important;
            border-radius: 8px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
    </style>

    <script defer src="{{ asset('architectui/assets/scripts/main.js') }}"></script>
    <script defer src="{{ asset('js/techcare-laptop3d.js') }}"></script>
    <script defer src="{{ asset('architectui/assets/scripts/demo.js') }}"></script>
    <script defer src="{{ asset('architectui/assets/scripts/toastr.js') }}"></script>
    <script defer src="{{ asset('architectui/assets/scripts/scrollbar.js') }}"></script>
    <script defer src="{{ asset('architectui/assets/scripts/chart_js.js') }}"></script>
    @stack('scripts')
</head>

<body>
    <div class="app-container app-theme-white body-tabs-shadow fixed-sidebar fixed-header">

        {{-- ========== HEADER ========== --}}
        <div class="app-header header-shadow">
            <div class="app-header__logo">
                <div class="logo-src"></div>
                <div class="header__pane ms-auto">
                    <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
                        <span class="hamburger-box"><span class="hamburger-inner"></span></span>
                    </button>
                </div>
            </div>

            <div class="app-header__mobile-menu">
                <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
                    <span class="hamburger-box"><span class="hamburger-inner"></span></span>
                </button>
            </div>

            <div class="app-header__menu">
                <button type="button" class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
                    <span class="btn-icon-wrapper"><i class="fa fa-ellipsis-v fa-w-6"></i></span>
                </button>
            </div>

            <div class="app-header__content">
                <div class="app-header-left">
                    <div class="search-wrapper">
                        <div class="input-holder">
                            <input class="search-input" placeholder="Type to search">
                            <button class="search-icon"><span></span></button>
                        </div>
                        <button class="btn-close"></button>
                    </div>
                </div>

                <div class="app-header-right">
                    <button type="button" id="theme-toggle" class="btn btn-sm btn-outline-secondary me-3" title="Toggle theme">
                        <i class="fa fa-moon" id="theme-icon"></i>
                    </button>
                    <div class="header-btn-lg pe-0">
                        <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="btn-group">
                                        <a data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="p-0 btn">
                                            <img width="42" height="42" class="rounded-circle" style="object-fit:cover"
                                                src="{{ auth()->user()->avatarUrl() }}" alt="">
                                            <i class="fa fa-angle-down ms-2 opacity-8"></i>
                                        </a>
                                        <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu dropdown-menu-right">
                                            <a href="{{ route('profile') }}" class="dropdown-item">Profile</a>
                                            <div tabindex="-1" class="dropdown-divider"></div>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item">Log out</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="widget-content-left ms-3 header-user-info">
                                    <div class="widget-heading">{{ auth()->user()->name }}</div>
                                    <div class="widget-subheading">{{ auth()->user()->roleLabel() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== BODY ========== --}}
        <div class="app-main">

            {{-- Sidebar --}}
            <div class="app-sidebar sidebar-shadow">
                <div class="app-header__logo">
                    <div class="logo-src"></div>
                    <div class="header__pane ms-auto">
                        <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
                            <span class="hamburger-box"><span class="hamburger-inner"></span></span>
                        </button>
                    </div>
                </div>

                <div class="scrollbar-sidebar">
                    <div class="app-sidebar__inner">
                        <ul class="vertical-nav-menu">
                            <li class="app-sidebar__heading">Menu</li>
                            <li>
                                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'mm-active' : '' }}">
                                    <i class="metismenu-icon pe-7s-graph2"></i> Dashboard
                                </a>
                            </li>

                            <li class="app-sidebar__heading">Service Management</li>
                            @if (Route::has('bookings.index'))
                            <li>
                                <a href="{{ route('bookings.index') }}" class="{{ request()->routeIs('bookings.*') ? 'mm-active' : '' }}">
                                    <i class="metismenu-icon pe-7s-date"></i> Service Bookings
                                </a>
                            </li>
                            @endif

                            @if (Route::has('services.index'))
                            <li>
                                <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'mm-active' : '' }}">
                                    <i class="metismenu-icon pe-7s-note2"></i> Service Catalog
                                </a>
                            </li>
                            @endif

                            @if (auth()->user()->hasRole('admin', 'admin_bengkel', 'technician', 'customer'))
                            @php
                            $trackingActive = request()->routeIs('tracking.*')
                            || (request()->routeIs('laptops.show') && request('from') === 'tracking');
                            $laptopsActive = request()->routeIs('laptops.*') && ! $trackingActive;
                            @endphp

                            @if (Route::has('tracking.index'))
                            <li>
                                <a href="{{ route('tracking.index') }}" class="{{ $trackingActive ? 'mm-active' : '' }}">
                                    <i class="metismenu-icon pe-7s-tools"></i> Service Tracking
                                </a>
                            </li>
                            @endif
                            @endif

                            <li class="app-sidebar__heading">Devices &amp; Workshops</li>
                            @if (auth()->user()->hasRole('admin', 'customer') && Route::has('laptops.index'))
                            <li>
                                <a href="{{ route('laptops.index') }}" class="{{ $laptopsActive ? 'mm-active' : '' }}">
                                    <i class="metismenu-icon pe-7s-monitor"></i>
                                    {{ auth()->user()->hasRole('admin') ? 'Laptops' : 'My Laptops' }}
                                </a>
                            </li>
                            @endif

                            @if (auth()->user()->hasRole('admin', 'admin_bengkel', 'technician') && Route::has('bengkels.index'))
                            <li>
                                <a href="{{ route('bengkels.index') }}" class="{{ request()->routeIs('bengkels.*') ? 'mm-active' : '' }}">
                                    <i class="metismenu-icon pe-7s-home"></i> Manage Workshops
                                </a>
                            </li>
                            @endif

                            <li class="app-sidebar__heading">Account &amp; Administration</li>
                            @if (Route::has('profile'))
                            <li>
                                <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile*') ? 'mm-active' : '' }}">
                                    <i class="metismenu-icon pe-7s-user"></i> My Profile
                                </a>
                            </li>
                            @endif

                            @if (auth()->user()->hasRole('admin') && Route::has('users.index'))
                            <li>
                                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'mm-active' : '' }}">
                                    <i class="metismenu-icon pe-7s-users"></i> Manage Users
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Konten halaman --}}
            <div class="app-main__outer">
                <div class="app-main__inner">
                    @yield('content')
                </div>

                <div class="app-wrapper-footer">
                    <div class="app-footer">
                        <div class="app-footer__inner">
                            <div class="app-footer-left">
                                <span class="nav-link">&copy; {{ date('Y') }} Techcare</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const html = document.documentElement;
        const header = document.querySelector('.app-header');
        const sidebar = document.querySelector('.app-sidebar');
        const icon = document.getElementById('theme-icon');

        function applyTheme(theme) {
            const dark = theme === 'dark';
            html.setAttribute('data-bs-theme', theme);
            header.classList.toggle('bg-dark', dark);
            header.classList.toggle('header-text-light', dark);
            sidebar.classList.toggle('bg-dark', dark);
            sidebar.classList.toggle('sidebar-text-light', dark);
            icon.className = dark ? 'fa fa-sun' : 'fa fa-moon';
            localStorage.setItem('theme', theme);
        }

        applyTheme(localStorage.getItem('theme') || 'light');

        document.getElementById('theme-toggle').addEventListener('click', function() {
            applyTheme(html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
        });
    });
</script>

</html>
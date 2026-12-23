<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1b5e">
    <title>@yield('title', 'Dashboard') · {{ config('app.name', 'AdhijasaRental') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="app-body">
<div class="app-shell {{ auth()->check() ? '' : 'guest-shell' }}">
    @auth
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <aside class="sidebar" id="appSidebar" aria-label="Navigasi utama">
        <a href="{{ route('dashboard') }}" class="brand"><span class="brand-logo-wrap"><img src="{{ asset('logo/logo-adhijasa.png') }}" alt="Logo Adhijasa" class="brand-logo"></span><span class="brand-copy"><strong>ADHIJASA</strong><small>RENTAL MANAGEMENT</small></span></a>
        <div class="sidebar-label">WORKSPACE</div>
        <nav class="sidebar-nav" aria-label="Menu aplikasi">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i><span>Dashboard</span></a>

            @if(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin', 'gudang']))
                <details class="sidebar-group" {{ request()->routeIs('customers.*', 'rentals.*', 'problems.*') ? 'open' : '' }}>
                    <summary class="sidebar-group-toggle"><i class="bi bi-calendar2-check"></i><span>Rental</span><i class="bi bi-chevron-down sidebar-chevron"></i></summary>
                    <div class="sidebar-submenu">
                        @if(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin']))
                            <a href="{{ route('customers.index') }}" class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"><i class="bi bi-people"></i><span>Data Customer</span></a>
                        @endif
                        <a href="{{ route('rentals.index') }}" class="sidebar-link {{ request()->routeIs('rentals.*') ? 'active' : '' }}"><i class="bi bi-clipboard2-check"></i><span>Data Rental</span></a>
                        @if(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin']))
                            <a href="{{ route('problems.index') }}" class="sidebar-link {{ request()->routeIs('problems.*') ? 'active' : '' }}"><i class="bi bi-exclamation-diamond"></i><span>Kendala Rental</span></a>
                        @endif
                    </div>
                </details>

                @if(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin']))
                <details class="sidebar-group" {{ request()->routeIs('maintenances.*', 'maintenance-accessories.*', 'services.*') ? 'open' : '' }}>
                    <summary class="sidebar-group-toggle"><i class="bi bi-tools"></i><span>Maintenance & Service</span><i class="bi bi-chevron-down sidebar-chevron"></i></summary>
                    <div class="sidebar-submenu">
                        <a href="{{ route('maintenances.index') }}" class="sidebar-link {{ request()->routeIs('maintenances.*') ? 'active' : '' }}"><i class="bi bi-tools"></i><span>Maintenance Item</span></a>
                        <a href="{{ route('maintenance-accessories.index') }}" class="sidebar-link {{ request()->routeIs('maintenance-accessories.*') ? 'active' : '' }}"><i class="bi bi-wrench-adjustable"></i><span>Maintenance Accessories</span></a>
                        <a href="{{ route('services.index') }}" class="sidebar-link {{ request()->routeIs('services.*') ? 'active' : '' }}"><i class="bi bi-gear-wide-connected"></i><span>Data Service</span></a>
                    </div>
                </details>
                @endif
            @endif

            <details class="sidebar-group" {{ request()->routeIs('accessories.*', 'stock-movements.*', 'items.*', 'transfers.*', 'rental-divisi.*', 'divisions.*', 'categories.*') ? 'open' : '' }}>
                <summary class="sidebar-group-toggle"><i class="bi bi-boxes"></i><span>Inventaris & Stok</span><i class="bi bi-chevron-down sidebar-chevron"></i></summary>
                <div class="sidebar-submenu">
                    <a href="{{ route('accessories.index') }}" class="sidebar-link {{ request()->routeIs('accessories.*') ? 'active' : '' }}"><i class="bi bi-boxes"></i><span>Data Accessories</span></a>
                    <a href="{{ route('stock-movements.index') }}" class="sidebar-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}"><i class="bi bi-clock-history"></i><span>Riwayat Stok</span></a>
                    <a href="{{ route('items.index') }}" class="sidebar-link {{ request()->routeIs('items.*') ? 'active' : '' }}"><i class="bi bi-upc-scan"></i><span>Data Item</span></a>
                    <a href="{{ route('transfers.index') }}" class="sidebar-link {{ request()->routeIs('transfers.*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i><span>Transfer Stok</span></a>
                        <a href="{{ route('rental-divisi.index') }}" class="sidebar-link {{ request()->routeIs('rental-divisi.*') ? 'active' : '' }}"><i class="bi bi-building-check"></i><span>Peminjaman Divisi</span></a>
                    <a href="{{ route('divisions.index') }}" class="sidebar-link {{ request()->routeIs('divisions.*') ? 'active' : '' }}"><i class="bi bi-building"></i><span>Divisi</span></a>
                    <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"><i class="bi bi-tags"></i><span>Kategori</span></a>
                </div>
            </details>

            @if(auth()->user()->hasAnyRole(['superAdmin', 'manager', 'admin']))
                <details class="sidebar-group" {{ request()->routeIs('banks.*', 'reports.*') ? 'open' : '' }}>
                    <summary class="sidebar-group-toggle"><i class="bi bi-graph-up-arrow"></i><span>Laporan & Keuangan</span><i class="bi bi-chevron-down sidebar-chevron"></i></summary>
                    <div class="sidebar-submenu">
                        <a href="{{ route('banks.index') }}" class="sidebar-link {{ request()->routeIs('banks.*') ? 'active' : '' }}"><i class="bi bi-bank"></i><span>Data Bank</span></a>
                        <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i><span>Laporan</span></a>
                    </div>
                </details>
            @endif

            @if(auth()->user()->hasAnyRole(['superAdmin', 'manager']))
                <details class="sidebar-group" {{ request()->routeIs('superadmin.users.*') ? 'open' : '' }}>
                    <summary class="sidebar-group-toggle"><i class="bi bi-sliders"></i><span>Manajemen</span><i class="bi bi-chevron-down sidebar-chevron"></i></summary>
                    <div class="sidebar-submenu">
                        @if(auth()->user()->hasRole('superAdmin'))
                            <a href="{{ route('superadmin.users.index') }}" class="sidebar-link {{ request()->routeIs('superadmin.users.*') ? 'active' : '' }}"><i class="bi bi-person-gear"></i><span>Manajemen Pengguna</span></a>
                        @endif
                        <a href="#" class="sidebar-link is-disabled" aria-disabled="true"><i class="bi bi-plug"></i><span>Integrasi Sistem</span><em>Segera</em></a>
                    </div>
                </details>
            @endif
        </nav>
        <div class="sidebar-bottom">
            <div class="support-card"><span class="support-icon"><i class="bi bi-shield-check"></i></span><strong>Data tetap aman</strong><p>Aktivitas stok dirancang dengan riwayat dan jejak audit.</p></div>
            <div class="sidebar-user"><div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><div class="user-meta"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->getRoleNames()->first() ?? 'User' }}</small></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit" title="Keluar"><i class="bi bi-box-arrow-right"></i></button></form></div>
        </div>
    </aside>
    @endauth
    <main class="main-area {{ auth()->check() ? '' : 'guest-main' }}">
        @auth
        <header class="topbar">
            <button class="mobile-menu" id="sidebarToggle" type="button" aria-label="Buka menu" aria-controls="appSidebar" aria-expanded="false"><i class="bi bi-list"></i></button>
            <div class="breadcrumb-line"><span>Workspace</span><i class="bi bi-chevron-right"></i><strong>@yield('breadcrumb', 'Dashboard')</strong></div>
            <div class="topbar-right"><a href="{{ route('notifications.index') }}" class="topbar-date position-relative text-decoration-none" title="Notifikasi"><i class="bi bi-bell"></i> Notifikasi @if(auth()->user()->unreadNotifications()->count())<span class="badge text-bg-danger">{{ auth()->user()->unreadNotifications()->count() }}</span>@endif</a><span class="system-status"><span></span> Sistem aktif</span><div class="topbar-date"><i class="bi bi-calendar3"></i> {{ now()->translatedFormat('d F Y') }}</div></div>
        </header>
        @endauth
        <div class="page-content {{ auth()->check() ? '' : 'guest-content' }}">
            @if(session('status'))<div class="alert alert-success border-0 shadow-sm">{{ session('status') }}</div>@endif
            @yield('content')
        </div>
        @auth
        <footer class="app-footer"><span>© {{ date('Y') }} AdhijasaRental</span><span>Rental Operations Platform</span></footer>
        @endauth
    </main>
</div>
@stack('scripts')
</body>
</html>

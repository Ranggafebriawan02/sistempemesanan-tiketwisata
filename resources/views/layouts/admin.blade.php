<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') &mdash; PT. Puma Star Jaya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('layouts.panel-style')
    @include('partials.micro-interactions-css')
    @stack('styles')
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

    <aside class="sidebar" id="appSidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2.5 19.5 21 12 2.5 4.5l3 7.5-3 7.5Z"/>
                    <path d="M5.5 12H21"/>
                </svg>
            </span>
            <span>
                <strong>PUMA STAR JAYA</strong>
                <small>Panel Admin</small>
            </span>
        </a>

        <div class="sidebar-section">
            <div class="sidebar-label">Utama</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
                <span class="dot"></span> Dashboard
            </a>
            <a href="{{ route('admin.paket.index') }}" class="nav-item {{ request()->routeIs('admin.paket.*') ? 'active' : '' }}" title="Paket Wisata">
                <span class="dot"></span> Paket Wisata
            </a>
            <a href="{{ route('admin.user.index') }}" class="nav-item {{ request()->routeIs('admin.user.*') ? 'active' : '' }}" title="Manajemen User">
                <span class="dot"></span> Manajemen User
            </a>
            <a href="{{ route('admin.pemesanan.index') }}" class="nav-item {{ request()->routeIs('admin.pemesanan.*') ? 'active' : '' }}" title="Data Pemesanan">
                <span class="dot"></span> Data Pemesanan
            </a>
            <a href="{{ route('laporan.pemesanan') }}" class="nav-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}" title="Laporan">
                <span class="dot"></span> Laporan
            </a>
        </div>

        <div class="sidebar-foot">
            &copy; {{ date('Y') }} PT. Puma Star Jaya<br>
            Sistem Pemesanan Paket Wisata
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div style="display: flex; align-items: center; gap: 12px;">
                <button type="button" class="btn-toggle-sidebar" onclick="toggleSidebar()" title="Buka/Tutup Sidebar" aria-label="Toggle Sidebar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
                <div>
                    <h1>@yield('title', 'Dashboard')</h1>
                    <div class="crumb">@yield('breadcrumb', 'Panel Admin')</div>
                </div>
            </div>

            <div class="topbar-actions">
                <a href="{{ route('home') }}" class="btn btn-outline btn-sm" target="_blank" rel="noopener">Lihat Situs</a>
                <div class="user-chip">
                    <div class="meta">
                        <strong>{{ auth()->user()->nama }}</strong>
                        <small>{{ auth()->user()->level }}</small>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="flash flash-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="flash flash-error">{{ session('error') }}</div>
            @endif
            @if (session('info'))
                <div class="flash flash-info">{{ session('info') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            if (window.innerWidth <= 900) {
                document.body.classList.toggle('sidebar-open');
            } else {
                document.body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('psj_sidebar_collapsed', document.body.classList.contains('sidebar-collapsed') ? '1' : '0');
            }
        }

        if (window.innerWidth > 900 && localStorage.getItem('psj_sidebar_collapsed') === '1') {
            document.body.classList.add('sidebar-collapsed');
        }
    </script>
    @stack('scripts')
    @include('partials.micro-interactions-js')
</body>
</html>

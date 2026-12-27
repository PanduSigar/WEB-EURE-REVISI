<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel | EURE')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/eure-admin-owner-palette.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="eure-panel-body eure-admin-theme">
@php
    $isPesananActive = request()->is('admin/pesanan*') || request()->is('admin/catat-transaksi*');
@endphp

<header class="eure-panel-topbar">
    <div class="eure-panel-sidebar__rule" aria-hidden="true">
        <span class="eure-panel-sidebar__rule-ink"></span>
        <span class="eure-panel-sidebar__rule-accent"></span>
        <span class="eure-panel-sidebar__rule-ink"></span>
    </div>
    <div class="eure-panel-topbar__inner">
        <a href="{{ url('/admin/dashboard') }}" class="flex items-center gap-2.5" aria-label="EURE Admin Dashboard">
            <img src="{{ asset('images/eure-logo.png') }}" alt="EURE" width="512" height="227" class="eure-panel-brand__img">
            <span class="eure-panel-brand__tag">ADMIN</span>
        </a>
        <button
            type="button"
            id="adminDrawerToggle"
            class="eure-panel-menu-btn"
            aria-expanded="false"
            aria-controls="adminSidebar"
        >
            Menu
        </button>
    </div>
</header>

<div id="adminDrawerBackdrop" class="eure-panel-backdrop" aria-hidden="true"></div>

<div class="eure-panel-shell">
    <aside id="adminSidebar" class="eure-panel-sidebar" aria-label="Navigasi Admin">
        <div class="eure-panel-sidebar__rule" aria-hidden="true">
            <span class="eure-panel-sidebar__rule-ink"></span>
            <span class="eure-panel-sidebar__rule-accent"></span>
            <span class="eure-panel-sidebar__rule-ink"></span>
        </div>

        <div class="eure-panel-sidebar__body">
            <div>
                <a href="{{ url('/admin/dashboard') }}" class="eure-panel-brand" aria-label="EURE Admin Dashboard">
                    <img src="{{ asset('images/eure-logo.png') }}" alt="EURE" width="512" height="227" class="eure-panel-brand__img">
                    <span class="eure-panel-brand__tag">ADMIN</span>
                </a>

                <nav class="eure-panel-nav" aria-label="Menu utama admin">
                    <a
                        href="{{ url('/admin/dashboard') }}"
                        class="eure-panel-link {{ request()->is('admin/dashboard') ? 'is-active' : '' }}"
                        @if(request()->is('admin/dashboard')) aria-current="page" @endif
                    >
                        <span class="eure-panel-link__left">
                            <svg class="eure-panel-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="3" width="7" height="7" rx="1"/>
                                <rect x="3" y="14" width="7" height="7" rx="1"/>
                                <rect x="14" y="14" width="7" height="7" rx="1"/>
                            </svg>
                            Dashboard
                        </span>
                    </a>

                    <div>
                        <button
                            type="button"
                            id="pesananMenuBtn"
                            onclick="togglePesananMenu()"
                            class="eure-panel-link {{ $isPesananActive ? 'is-active' : '' }}"
                            aria-expanded="{{ $isPesananActive ? 'true' : 'false' }}"
                            aria-controls="pesananSubmenu"
                        >
                            <span class="eure-panel-link__left">
                                <svg class="eure-panel-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                Pesanan
                            </span>
                            <svg id="pesananChevron" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true" style="transition:transform 0.18s ease;{{ $isPesananActive ? 'transform:rotate(180deg);' : '' }}">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div id="pesananSubmenu" class="eure-panel-submenu" @if(!$isPesananActive) hidden @endif>
                            <a
                                href="{{ url('/admin/pesanan') }}"
                                class="eure-panel-sublink {{ request()->is('admin/pesanan*') ? 'is-active' : '' }}"
                                @if(request()->is('admin/pesanan*')) aria-current="page" @endif
                            >
                                Pesanan Website
                            </a>
                            <a
                                href="{{ url('/admin/catat-transaksi') }}"
                                class="eure-panel-sublink {{ request()->is('admin/catat-transaksi*') ? 'is-active' : '' }}"
                                @if(request()->is('admin/catat-transaksi*')) aria-current="page" @endif
                            >
                                Catat Transaksi Platform
                            </a>
                        </div>
                    </div>

                    <a
                        href="{{ url('/admin/stok') }}"
                        class="eure-panel-link {{ request()->is('admin/stok*') ? 'is-active' : '' }}"
                        @if(request()->is('admin/stok*')) aria-current="page" @endif
                    >
                        <span class="eure-panel-link__left">
                            <svg class="eure-panel-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8v13H3V8M1 3h22v5H1zM10 12h4"/>
                            </svg>
                            Stok
                        </span>
                    </a>

                    <a
                        href="{{ url('/admin/produk') }}"
                        class="eure-panel-link {{ request()->is('admin/produk*') ? 'is-active' : '' }}"
                        @if(request()->is('admin/produk*')) aria-current="page" @endif
                    >
                        <span class="eure-panel-link__left">
                            <svg class="eure-panel-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>
                            </svg>
                            Produk
                        </span>
                    </a>

                    <a
                        href="{{ url('/admin/platform') }}"
                        class="eure-panel-link {{ request()->is('admin/platform*') ? 'is-active' : '' }}"
                        @if(request()->is('admin/platform*')) aria-current="page" @endif
                    >
                        <span class="eure-panel-link__left">
                            <svg class="eure-panel-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                            </svg>
                            Platform
                        </span>
                    </a>

                    <a
                        href="{{ url('/admin/kategori') }}"
                        class="eure-panel-link {{ request()->is('admin/kategori*') ? 'is-active' : '' }}"
                        @if(request()->is('admin/kategori*')) aria-current="page" @endif
                    >
                        <span class="eure-panel-link__left">
                            <svg class="eure-panel-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/>
                            </svg>
                            Kategori
                        </span>
                    </a>

                    <a
                        href="{{ url('/admin/pelanggan') }}"
                        class="eure-panel-link {{ request()->is('admin/pelanggan*') ? 'is-active' : '' }}"
                        @if(request()->is('admin/pelanggan*')) aria-current="page" @endif
                    >
                        <span class="eure-panel-link__left">
                            <svg class="eure-panel-icon" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            Pelanggan
                        </span>
                    </a>
                </nav>
            </div>

            <div class="eure-panel-footer">
                <a href="{{ url('/') }}" class="eure-panel-store-link">Lihat Toko EURE</a>
                <form action="{{ route('admin.logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="eure-panel-logout">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="eure-panel-main">
        @yield('content')
    </main>
</div>

@vite(['resources/css/eure-panel.css'])

<script>
    function togglePesananMenu() {
        const sub = document.getElementById('pesananSubmenu');
        const btn = document.getElementById('pesananMenuBtn');
        const chev = document.getElementById('pesananChevron');
        if (!sub || !btn) return;
        const willOpen = sub.hidden;
        sub.hidden = !willOpen;
        btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (chev) chev.style.transform = willOpen ? 'rotate(180deg)' : 'rotate(0deg)';
    }

    (function () {
        const toggle = document.getElementById('adminDrawerToggle');
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('adminDrawerBackdrop');
        if (!toggle || !sidebar || !backdrop) return;

        const closeDrawer = () => {
            sidebar.classList.remove('is-open');
            backdrop.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        };

        toggle.addEventListener('click', () => {
            const open = sidebar.classList.toggle('is-open');
            backdrop.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        backdrop.addEventListener('click', closeDrawer);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
                closeDrawer();
                toggle.focus();
            }
        });
    })();
</script>
</body>
</html>

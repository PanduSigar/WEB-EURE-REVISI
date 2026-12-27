<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Owner Panel | EURE')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/eure-admin-owner-palette.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="eure-panel-body eure-owner-theme">
    @php
        $isDashboardActive = request()->is('pemilik/dashboard');
        $isReportActive = request()->is('pemilik/laporan*');
        $isDashboardGroupActive = $isDashboardActive || $isReportActive;
        $isStockActive = request()->is('pemilik/monitoring-stok*');
    @endphp

    <header class="eure-panel-topbar">
        <div class="eure-panel-sidebar__rule" aria-hidden="true">
            <span class="eure-panel-sidebar__rule-ink"></span>
            <span class="eure-panel-sidebar__rule-accent"></span>
            <span class="eure-panel-sidebar__rule-ink"></span>
        </div>
        <div class="eure-panel-topbar__inner">
            <a href="/pemilik/dashboard" class="flex items-center gap-2.5" aria-label="EURE Pemilik Dashboard">
                <img src="{{ asset('images/eure-logo.png') }}" alt="EURE" width="512" height="227" class="eure-panel-brand__img">
                <span class="eure-panel-brand__tag">PEMILIK</span>
            </a>
            <button
                type="button"
                id="ownerDrawerToggle"
                class="eure-panel-menu-btn"
                aria-expanded="false"
                aria-controls="ownerSidebar"
            >
                Menu
            </button>
        </div>
    </header>

    <div id="ownerDrawerBackdrop" class="eure-panel-backdrop" aria-hidden="true"></div>

    <div class="eure-panel-shell">
        <aside id="ownerSidebar" class="eure-panel-sidebar" aria-label="Navigasi Pemilik">
            <div class="eure-panel-sidebar__rule" aria-hidden="true">
                <span class="eure-panel-sidebar__rule-ink"></span>
                <span class="eure-panel-sidebar__rule-accent"></span>
                <span class="eure-panel-sidebar__rule-ink"></span>
            </div>

            <div class="eure-panel-sidebar__body">
                <div>
                    <a href="/pemilik/dashboard" class="eure-panel-brand" aria-label="EURE Pemilik Dashboard">
                        <img src="{{ asset('images/eure-logo.png') }}" alt="EURE" width="512" height="227" class="eure-panel-brand__img">
                        <span class="eure-panel-brand__tag">PEMILIK</span>
                    </a>

                    <nav class="eure-panel-nav" aria-label="Navigasi pemilik">
                        <div>
                            <button
                                type="button"
                                id="ownerDashboardToggle"
                                class="eure-panel-link {{ $isDashboardGroupActive ? 'is-active' : '' }}"
                                aria-expanded="true"
                                aria-controls="ownerDashboardSubmenu"
                            >
                                <span class="eure-panel-link__left">
                                    <svg class="eure-panel-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <rect x="3.5" y="4.5" width="17" height="15" rx="2" stroke="currentColor" stroke-width="1.6"/>
                                        <path d="M3.5 9.5h17M9.5 9.5v10M14.5 9.5v10" stroke="currentColor" stroke-width="1.6"/>
                                    </svg>
                                    <span>Dashboard</span>
                                </span>
                                <svg id="ownerDashChevron" width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true" style="transition:transform 0.18s ease;">
                                    <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>

                            <div id="ownerDashboardSubmenu" class="eure-panel-submenu">
                                <a
                                    href="/pemilik/dashboard"
                                    class="eure-panel-sublink {{ $isDashboardActive ? 'is-active' : '' }}"
                                    @if($isDashboardActive) aria-current="page" @endif
                                >
                                    Laporan Harian
                                </a>
                                <a
                                    href="/pemilik/laporan/bulanan"
                                    class="eure-panel-sublink {{ $isReportActive ? 'is-active' : '' }}"
                                    @if($isReportActive) aria-current="page" @endif
                                >
                                    Laporan Bulanan
                                </a>
                            </div>
                        </div>

                        <a
                            href="/pemilik/monitoring-stok"
                            class="eure-panel-link {{ $isStockActive ? 'is-active' : '' }}"
                            @if($isStockActive) aria-current="page" @endif
                        >
                            <span class="eure-panel-link__left">
                                <svg class="eure-panel-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                    <rect x="9" y="3" width="6" height="4" rx="1" stroke="currentColor" stroke-width="1.6"/>
                                    <path d="m9.5 14 2 2 3.5-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Produk &amp; Stok</span>
                            </span>
                        </a>
                    </nav>
                </div>

                <div class="eure-panel-footer">
                    <a href="{{ url('/') }}" class="eure-panel-store-link">Lihat Toko EURE</a>
                    <form action="/pemilik/keluar" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="eure-panel-logout">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 5H5v14h5M14 8l4 4-4 4M18 12H9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="eure-panel-main">
            @if (session('success') || session('error'))
                <div class="mb-6">
                    @if (session('success'))
                        <div class="rounded-md border px-4 py-3 text-sm font-medium" style="border-color: color-mix(in srgb, var(--eure-channel-wa) 28%, var(--eure-surface)); background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface)); color: var(--eure-channel-wa);" role="status">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="mt-2 rounded-md border px-4 py-3 text-sm font-medium" style="border-color: color-mix(in srgb, var(--eure-channel-shopee) 28%, var(--eure-surface)); background: color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface)); color: var(--eure-channel-shopee);" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @vite(['resources/css/eure-panel.css'])

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('ownerDashboardToggle');
            const submenu = document.getElementById('ownerDashboardSubmenu');
            const chevron = document.getElementById('ownerDashChevron');

            toggleBtn?.addEventListener('click', function () {
                const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
                toggleBtn.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
                if (submenu) submenu.hidden = isExpanded;
                if (chevron) chevron.style.transform = isExpanded ? 'rotate(-90deg)' : 'rotate(0deg)';
            });

            const drawerBtn = document.getElementById('ownerDrawerToggle');
            const sidebar = document.getElementById('ownerSidebar');
            const backdrop = document.getElementById('ownerDrawerBackdrop');
            if (!drawerBtn || !sidebar || !backdrop) return;

            const closeDrawer = () => {
                sidebar.classList.remove('is-open');
                backdrop.classList.remove('is-open');
                drawerBtn.setAttribute('aria-expanded', 'false');
            };

            drawerBtn.addEventListener('click', () => {
                const open = sidebar.classList.toggle('is-open');
                backdrop.classList.toggle('is-open', open);
                drawerBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });

            backdrop.addEventListener('click', closeDrawer);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
                    closeDrawer();
                    drawerBtn.focus();
                }
            });
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EURE | Hijab & Accessories')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/eure-customer.css', 'resources/js/app.js'])
</head>
@php
    $isHome = request()->is('/');
    $currentKoleksi = request()->query('koleksi');
    $currentKategoriNama = request()->query('kategori_nama');
    $hijabCategories = [
        'Hijab Paris',
        'Pashmina Viscose',
        'Pashmina Kaos',
        'Pashmina Instan',
        'Pashmina Bandana',
        'Segiempat Paris',
    ];
    $isHijabsActive = $currentKoleksi === 'all-hijabs' || in_array($currentKategoriNama, $hijabCategories, true);
    $isAccessoriesActive = strcasecmp((string) $currentKategoriNama, 'Accessories') === 0;
    $isNewArrivalActive = $currentKoleksi === 'new-arrival';
    $wishlistBadgeCount = (int) ($headerWishlistCount ?? count($wishlistedProductIds ?? []));
    $cartBadgeCount = (int) ($headerCartCount ?? 0);
    $isLoggedIn = Auth::guard('web')->check();
@endphp
<body class="eure-site-body {{ $isHome ? 'view-home' : 'view-subpage' }}">

    <!-- TOP ANNOUNCEMENT BAR -->
    <div class="announcement-bar" role="region" aria-label="Informasi Gratis Ongkir: Gratis Ongkir Seluruh Indonesia, Min. Belanja Rp 300.000">
        <div class="announcement-track">
            <div class="announcement-group">
                @for($i = 0; $i < 6; $i++)
                    <span class="announcement-item">Gratis Ongkir Seluruh Indonesia<span class="banner-sep" aria-hidden="true">|</span>Min. Belanja Rp 300.000<span class="banner-dot" aria-hidden="true">&bull;</span></span>
                @endfor
            </div>
            <div class="announcement-group" aria-hidden="true">
                @for($i = 0; $i < 6; $i++)
                    <span class="announcement-item">Gratis Ongkir Seluruh Indonesia<span class="banner-sep" aria-hidden="true">|</span>Min. Belanja Rp 300.000<span class="banner-dot" aria-hidden="true">&bull;</span></span>
                @endfor
            </div>
        </div>
    </div>

    <!-- HEADER -->
    <header id="siteHeader" class="site-header {{ $isHome ? '' : 'solid' }}">
        <!-- Mobile Hamburger -->
        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobileDrawer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h12"/>
            </svg>
        </button>

        <!-- Desktop Left Navigation -->
        <nav class="header-left" aria-label="Navigasi utama">
            <a href="/katalog?koleksi=new-arrival" class="nav-link {{ $isNewArrivalActive ? 'active' : '' }}">New Arrival</a>

            <div class="nav-dropdown-wrap" id="hijabsNavWrap">
                <button
                    type="button"
                    class="nav-trigger {{ $isHijabsActive ? 'active' : '' }}"
                    id="hijabsTrigger"
                    aria-haspopup="true"
                    aria-expanded="false"
                    aria-controls="hijabsMega"
                >
                    <span>Hijabs</span>
                </button>
                <div id="hijabsMega" class="mega-menu" role="menu" aria-label="Kategori Hijabs">
                    <ul class="mega-list">
                        <li class="mega-list-all">
                            <a href="/katalog?koleksi=all-hijabs" role="menuitem">Shop All Hijabs</a>
                        </li>
                        @foreach($hijabCategories as $catName)
                            <li>
                                <a href="/katalog?kategori_nama={{ urlencode($catName) }}" role="menuitem">{{ $catName }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <a href="/katalog?kategori_nama=Accessories" class="nav-link {{ $isAccessoriesActive ? 'active' : '' }}">Accessories</a>
        </nav>

        <!-- Center Exact EURE Logo -->
        <a href="/" class="brand-link" aria-label="Beranda EURE">
            @include('customer.partials.eure-logo')
        </a>

        <!-- Right Action Icons -->
        <div class="header-right">
            <button type="button" id="searchToggleBtn" class="icon-btn" aria-label="Cari produk" aria-expanded="false" aria-controls="searchPanel" title="Cari produk">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
            </button>

            <a href="/wishlist" class="icon-btn {{ request()->is('wishlist*') ? 'active' : '' }}" data-nav="wishlist" aria-label="Wishlist" title="Wishlist">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M12 20.2s-7.2-4.55-9-9.1C1.7 7.8 3.9 4.8 7.1 4.8c1.9 0 3.6 1 4.9 2.55 1.3-1.55 3-2.55 4.9-2.55 3.2 0 5.4 3 4.1 6.3-1.8 4.55-9 9.1-9 9.1Z"/>
                </svg>
                <span class="cart-count {{ $wishlistBadgeCount === 0 ? 'empty' : '' }}">{{ $wishlistBadgeCount }}</span>
            </a>

            <a
                href="{{ $isLoggedIn ? '/profil' : '/masuk' }}"
                class="icon-btn {{ request()->is('profil*', 'pesanan-saya*', 'masuk', 'daftar', 'lupa-kata-sandi') ? 'active' : '' }}"
                data-nav="profile"
                aria-label="{{ $isLoggedIn ? 'Profil saya' : 'Masuk akun' }}"
                title="{{ $isLoggedIn ? Auth::guard('web')->user()->nama : 'Masuk' }}"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <circle cx="12" cy="8" r="3.5"/>
                    <path d="M5 19.5c0-3.6 3.1-6 7-6s7 2.4 7 6"/>
                </svg>
                <span class="account-dot {{ $isLoggedIn ? 'visible' : '' }}" aria-hidden="true"></span>
            </a>

            <a href="/keranjang" class="icon-btn {{ request()->is('keranjang*', 'checkout*') ? 'active' : '' }}" aria-label="Keranjang belanja" title="Keranjang belanja">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M5 8h14l-1.2 12H6.2L5 8Z"/>
                    <path d="M9 8V6a3 3 0 0 1 6 0v2"/>
                </svg>
                <span class="cart-count {{ $cartBadgeCount === 0 ? 'empty' : '' }}">{{ $cartBadgeCount }}</span>
            </a>
        </div>
    </header>

    <!-- LIVE SEARCH OVERLAY -->
    <div id="searchBackdrop" class="search-backdrop" aria-hidden="true"></div>
    <div id="searchPanel" class="search-panel" role="dialog" aria-label="Pencarian produk">
        <form action="/katalog" method="GET" class="search-bar" role="search">
            <svg viewBox="0 0 24 24" fill="none" stroke="#6c6762" width="16" height="16" stroke-width="1.5" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-3.5-3.5"/>
            </svg>
            <label for="searchInput" class="sr-only">Cari koleksi EURE</label>
            <input id="searchInput" name="q" type="search" value="{{ request()->query('q', '') }}" placeholder="Cari hijab paris, viscose, kaos, accessories..." autocomplete="off">
            <button type="submit" class="search-submit-btn">Cari</button>
            <button type="button" id="searchCloseBtn" aria-label="Tutup pencarian" style="font-size:22px;line-height:1;color:#6c6762;">&times;</button>
        </form>
        <div id="searchResults" class="search-results hidden"></div>
    </div>

    <!-- MOBILE NAV DRAWER -->
    <div id="mobileOverlay" class="drawer-overlay" aria-hidden="true"></div>
    <aside id="mobileDrawer" class="mobile-drawer" aria-label="Menu mobile">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <a href="/" style="color:var(--ink);" aria-label="Beranda EURE">
                @include('customer.partials.eure-logo')
            </a>
            <button type="button" id="mobileCloseBtn" aria-label="Tutup menu" style="font-size:24px;color:var(--ink);line-height:1;">&times;</button>
        </div>
        <ul class="mobile-nav-list">
            <li><a href="/katalog?koleksi=new-arrival">New Arrival</a></li>
            <li>
                <button type="button" id="mobileSubToggle" aria-expanded="false" aria-controls="mobileHijabsSub">
                    <span>Hijabs</span>
                    <span id="mobileSubIcon">+</span>
                </button>
                <ul id="mobileHijabsSub" class="mobile-sub">
                    <li><a href="/katalog?koleksi=all-hijabs" style="color:var(--wine);font-weight:500;">Shop All Hijabs</a></li>
                    @foreach($hijabCategories as $catName)
                        <li><a href="/katalog?kategori_nama={{ urlencode($catName) }}">{{ $catName }}</a></li>
                    @endforeach
                </ul>
            </li>
            <li><a href="/katalog?kategori_nama=Accessories">Accessories</a></li>
            <li><a href="/wishlist">Wishlist</a></li>
            <li><a href="/keranjang">Keranjang</a></li>
            @if($isLoggedIn)
                <li><a href="/profil">Profil Saya</a></li>
                <li><a href="/pesanan-saya">Riwayat Pesanan</a></li>
            @else
                <li><a href="/masuk">Masuk / Daftar</a></li>
            @endif
        </ul>
    </aside>

    @if (session('success') || session('error'))
        <div class="eure-flash-wrap" id="eureFlashWrap">
            @if (session('success'))
                <div class="eure-flash eure-flash--success" role="status">
                    <span>{{ session('success') }}</span>
                    <button type="button" class="eure-flash__close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
                </div>
            @endif
            @if (session('error'))
                <div class="eure-flash eure-flash--error" style="margin-top:8px;" role="alert">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="eure-flash__close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
                </div>
            @endif
        </div>
    @endif

    <main id="mainContent">
        @yield('content')
    </main>

    <!-- BALANCED EDITORIAL FOOTER -->
    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-top">
                <div class="footer-brand-col">
                    <a href="/" class="footer-brand-link" aria-label="Beranda EURE">
                        @include('customer.partials.eure-logo')
                    </a>
                    <p class="footer-tagline">Hijab dan aksesori bernuansa lembut yang dirancang untuk melengkapi keseharian Anda dari pagi hingga malam.</p>
                </div>

                <div class="footer-col">
                    <h4 class="footer-col-title">About Eure</h4>
                    <ul>
                        <li><a href="/katalog?koleksi=new-arrival">New Arrival</a></li>
                        <li><a href="/katalog?koleksi=best-seller">Best Seller</a></li>
                        <li><a href="/katalog?koleksi=all-hijabs">Hijabs</a></li>
                        <li><a href="/katalog?kategori_nama=Accessories">Accessories</a></li>
                    </ul>
                </div>

                <div class="footer-col footer-col-categories">
                    <h4 class="footer-col-title">Categories</h4>
                    <ul>
                        @foreach($hijabCategories as $catName)
                            <li><a href="/katalog?kategori_nama={{ urlencode($catName) }}">{{ $catName }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="footer-col">
                    <h4 class="footer-col-title">Information</h4>
                    <ul>
                        <li><button type="button" data-info-modal="terms">Terms &amp; Conditions</button></li>
                        <li><button type="button" data-info-modal="privacy">Privacy Policy</button></li>
                        <li><button type="button" data-info-modal="care">Care Guide</button></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="social-links" aria-label="Media Sosial EURE">
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram EURE">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" width="18" height="18" stroke-width="1.5" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
                        </svg>
                    </a>
                    <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer" aria-label="TikTok EURE">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="17" height="17" aria-hidden="true">
                            <path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3s-1.88.09-3.24-1.48Z"/>
                        </svg>
                    </a>
                </div>
                <p class="copyright">EURE.CO.ID | {{ date('Y') }} All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- INFORMATION MODAL (Terms / Privacy / Care Guide) -->
    <div id="infoOverlay" class="modal-backdrop" aria-hidden="true">
        <div class="simple-dialog" role="dialog" aria-modal="true" aria-labelledby="infoModalTitle">
            <button type="button" class="modal-close" id="infoCloseBtn" aria-label="Tutup informasi">&times;</button>
            <h3 class="dialog-title" id="infoModalTitle">Information</h3>
            <div id="infoModalBody" style="font-size:13px;color:var(--muted);line-height:1.8;margin-top:12px;"></div>
        </div>
    </div>

    <script>
        (() => {
            const isHome = document.body.classList.contains('view-home');
            const header = document.getElementById('siteHeader');
            const hijabsWrap = document.getElementById('hijabsNavWrap');
            const hijabsTrigger = document.getElementById('hijabsTrigger');
            const hijabsMega = document.getElementById('hijabsMega');
            const searchToggleBtn = document.getElementById('searchToggleBtn');
            const searchCloseBtn = document.getElementById('searchCloseBtn');
            const searchBackdrop = document.getElementById('searchBackdrop');
            const searchPanel = document.getElementById('searchPanel');
            const searchInput = document.getElementById('searchInput');
            const searchResults = document.getElementById('searchResults');
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileCloseBtn = document.getElementById('mobileCloseBtn');
            const mobileOverlay = document.getElementById('mobileOverlay');
            const mobileDrawer = document.getElementById('mobileDrawer');
            const mobileSubToggle = document.getElementById('mobileSubToggle');
            const mobileHijabsSub = document.getElementById('mobileHijabsSub');
            const mobileSubIcon = document.getElementById('mobileSubIcon');
            const infoOverlay = document.getElementById('infoOverlay');
            const infoCloseBtn = document.getElementById('infoCloseBtn');
            const infoModalTitle = document.getElementById('infoModalTitle');
            const infoModalBody = document.getElementById('infoModalBody');

            const catalogItems = @json($headerSearchCatalog ?? []);
            const rupiah = new Intl.NumberFormat('id-ID');

            const updateHeaderState = () => {
                if (!header || !isHome) return;
                const solid = window.scrollY > 40 || hijabsMega?.classList.contains('open') || searchPanel?.classList.contains('open');
                header.classList.toggle('solid', Boolean(solid));
            };

            const closeMega = () => {
                if (!hijabsMega || !hijabsTrigger) return;
                hijabsMega.classList.remove('open');
                hijabsTrigger.setAttribute('aria-expanded', 'false');
                updateHeaderState();
            };

            const openMega = () => {
                if (!hijabsMega || !hijabsTrigger) return;
                closeSearch();
                hijabsMega.classList.add('open');
                hijabsTrigger.setAttribute('aria-expanded', 'true');
                updateHeaderState();
            };

            hijabsTrigger?.addEventListener('click', (e) => {
                e.stopPropagation();
                if (hijabsMega.classList.contains('open')) {
                    closeMega();
                } else {
                    openMega();
                }
            });

            hijabsWrap?.addEventListener('mouseenter', () => {
                if (window.innerWidth > 768) openMega();
            });
            hijabsWrap?.addEventListener('mouseleave', () => {
                if (window.innerWidth > 768) closeMega();
            });

            const closeSearch = () => {
                if (!searchPanel || !searchBackdrop) return;
                searchPanel.classList.remove('open');
                searchBackdrop.classList.remove('open');
                searchToggleBtn?.setAttribute('aria-expanded', 'false');
                updateHeaderState();
            };

            const openSearch = () => {
                if (!searchPanel || !searchBackdrop) return;
                closeMega();
                searchPanel.classList.add('open');
                searchBackdrop.classList.add('open');
                searchToggleBtn?.setAttribute('aria-expanded', 'true');
                updateHeaderState();
                window.setTimeout(() => searchInput?.focus(), 60);
            };

            searchToggleBtn?.addEventListener('click', () => {
                if (searchPanel?.classList.contains('open')) {
                    closeSearch();
                } else {
                    openSearch();
                }
            });
            searchCloseBtn?.addEventListener('click', closeSearch);
            searchBackdrop?.addEventListener('click', closeSearch);

            const escapeHtml = (str) => String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');

            const renderLiveSearch = () => {
                if (!searchInput || !searchResults || !searchPanel) return;
                const q = searchInput.value.trim().toLowerCase();
                if (!q) {
                    searchPanel.classList.remove('has-query');
                    searchResults.classList.add('hidden');
                    searchResults.innerHTML = '';
                    return;
                }
                searchPanel.classList.add('has-query');
                searchResults.classList.remove('hidden');
                const matches = catalogItems.filter((p) =>
                    p.name.toLowerCase().includes(q) || p.category.toLowerCase().includes(q)
                ).slice(0, 4);

                if (!matches.length) {
                    searchResults.innerHTML = `<p style="grid-column:1/-1;font-size:12.5px;color:var(--muted);padding:10px 0;">Tidak ada produk yang cocok dengan "${escapeHtml(searchInput.value.trim())}".</p>`;
                    return;
                }

                searchResults.innerHTML = matches.map((p) => `
                    <a href="${escapeHtml(p.url)}" class="search-card">
                        <div class="search-card-media">
                            <img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" width="240" height="320" loading="lazy">
                        </div>
                        <div class="search-card-name">${escapeHtml(p.name)}</div>
                        <div class="search-card-price">Rp ${rupiah.format(p.price)}</div>
                    </a>
                `).join('');
            };

            searchInput?.addEventListener('input', renderLiveSearch);

            // Mobile drawer
            const closeMobile = () => {
                mobileOverlay?.classList.remove('open');
                mobileDrawer?.classList.remove('open');
                mobileMenuBtn?.setAttribute('aria-expanded', 'false');
            };
            const openMobile = () => {
                mobileOverlay?.classList.add('open');
                mobileDrawer?.classList.add('open');
                mobileMenuBtn?.setAttribute('aria-expanded', 'true');
            };
            mobileMenuBtn?.addEventListener('click', openMobile);
            mobileCloseBtn?.addEventListener('click', closeMobile);
            mobileOverlay?.addEventListener('click', closeMobile);

            mobileSubToggle?.addEventListener('click', () => {
                const open = mobileHijabsSub?.classList.toggle('open');
                mobileSubToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (mobileSubIcon) mobileSubIcon.textContent = open ? '-' : '+';
            });

            // Footer Information Modal
            const infoPages = {
                terms: {
                    title: 'Terms & Conditions',
                    html: '<p>Harga yang tercantum pada katalog EURE dalam mata uang Rupiah (IDR). Seluruh foto produk diupayakan sedekat mungkin dengan warna asli kain; perbedaan tipis dapat terjadi karena kalibrasi layar masing-masing perangkat.</p><p style="margin-top:12px;">Stok produk diperbarui secara berkala dan dapat habis sewaktu-waktu tanpa pemberitahuan sebelumnya.</p>'
                },
                privacy: {
                    title: 'Privacy Policy',
                    html: '<p>Data yang Anda masukkan saat membuat akun maupun melakukan pemesanan digunakan sepenuhnya untuk keperluan pengiriman dan pembaruan koleksi resmi EURE. Kami tidak memperjualbelikan data pribadi pelanggan kepada pihak ketiga.</p>'
                },
                care: {
                    title: 'Care Guide',
                    html: '<p>&bull; Cuci tangan secara lembut menggunakan air dingin dan deterjen cair ringan.<br>&bull; Hindari memeras kuat atau menggunakan mesin pengering.<br>&bull; Jemur di tempat teduh tanpa paparan matahari langsung.<br>&bull; Setrika dengan suhu rendah pada sisi dalam kain, terutama untuk bahan viscose dan paris.</p>'
                }
            };

            const closeInfoModal = () => {
                infoOverlay?.classList.remove('open');
                infoOverlay?.setAttribute('aria-hidden', 'true');
            };

            document.querySelectorAll('[data-info-modal]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const key = btn.getAttribute('data-info-modal');
                    const data = infoPages[key];
                    if (!data || !infoOverlay) return;
                    if (infoModalTitle) infoModalTitle.textContent = data.title;
                    if (infoModalBody) infoModalBody.innerHTML = data.html;
                    infoOverlay.classList.add('open');
                    infoOverlay.setAttribute('aria-hidden', 'false');
                });
            });

            infoCloseBtn?.addEventListener('click', closeInfoModal);
            infoOverlay?.addEventListener('click', (e) => {
                if (e.target === infoOverlay) closeInfoModal();
            });

            document.addEventListener('click', (e) => {
                if (hijabsMega?.classList.contains('open') && !hijabsWrap?.contains(e.target)) {
                    closeMega();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') return;
                closeMega();
                closeSearch();
                closeMobile();
                closeInfoModal();
            });

            window.addEventListener('scroll', updateHeaderState, { passive: true });
            updateHeaderState();
        })();
    </script>

    @include('customer.partials.chatbot')
</body>
</html>

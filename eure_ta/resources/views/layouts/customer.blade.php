<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
        <button type="button" class="mobile-menu-btn" onclick="openMobileNav()" aria-label="Menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h12"/>
            </svg>
        </button>

        <nav class="header-left" aria-label="Primary Navigation">
            <a href="/katalog?koleksi=new-arrival" class="nav-link {{ $isNewArrivalActive ? 'active' : '' }}" data-nav="new-arrival">New Arrival</a>

            <div class="nav-dropdown-wrap" id="hijabsNavWrap">
                <button
                    type="button"
                    class="nav-trigger {{ $isHijabsActive ? 'active' : '' }}"
                    id="hijabsTrigger"
                    aria-haspopup="true"
                    aria-expanded="false"
                    aria-controls="hijabsMega"
                    onclick="toggleMegaMenu(event)"
                >Hijabs</button>
                <div id="hijabsMega" class="mega-menu" role="menu" aria-label="Hijabs categories">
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

            <a href="/katalog?kategori_nama=Accessories" class="nav-link {{ $isAccessoriesActive ? 'active' : '' }}" data-nav="Accessories">Accessories</a>
        </nav>

        <a href="/" class="brand-link" aria-label="EURE Home">
            @include('customer.partials.eure-logo')
        </a>

        <div class="header-right">
            <button type="button" class="icon-btn" onclick="toggleSearch()" aria-label="Search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            </button>

            <a
                href="/wishlist"
                class="icon-btn {{ request()->is('wishlist*') ? 'active' : '' }}"
                data-nav="wishlist"
                onclick="return handleHeaderWishlistClick(event)"
                aria-label="Wishlist"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M12 20.2s-7.2-4.55-9-9.1C1.7 7.8 3.9 4.8 7.1 4.8c1.9 0 3.6 1 4.9 2.55 1.3-1.55 3-2.55 4.9-2.55 3.2 0 5.4 3 4.1 6.3-1.8 4.55-9 9.1-9 9.1Z"/></svg>
                <span id="wishlistCount" class="cart-count {{ $wishlistBadgeCount === 0 ? 'empty' : '' }}">{{ $wishlistBadgeCount }}</span>
            </a>

            <a
                href="{{ $isLoggedIn ? '/profil' : '/masuk' }}"
                class="icon-btn {{ request()->is('profil*', 'pesanan-saya*', 'masuk', 'daftar', 'lupa-kata-sandi') ? 'active' : '' }}"
                data-nav="profile"
                onclick="return handleHeaderProfileClick(event)"
                aria-label="Profile"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 19.5c0-3.6 3.1-6 7-6s7 2.4 7 6"/></svg>
                <span id="accountDot" class="account-dot {{ $isLoggedIn ? 'visible' : '' }}"></span>
            </a>

            <button type="button" class="icon-btn" onclick="openCart()" aria-label="Cart">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M5 8h14l-1.2 12H6.2L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
                <span id="cartCount" class="cart-count {{ $cartBadgeCount === 0 ? 'empty' : '' }}">{{ $cartBadgeCount }}</span>
            </button>
        </div>
    </header>

    <!-- LIVE SEARCH OVERLAY -->
    <div id="searchBackdrop" class="search-backdrop" onclick="closeSearch()"></div>
    <div id="searchPanel" class="search-panel">
        <form action="/katalog" method="GET" class="search-bar" role="search">
            <svg viewBox="0 0 24 24" fill="none" stroke="#6c6762" width="16" height="16" stroke-width="1.5" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <label for="searchInput" class="sr-only">Cari koleksi EURE</label>
            <input id="searchInput" name="q" type="text" value="{{ request()->query('q', '') }}" placeholder="Search hijabs, scrunchies, or accessories..." autocomplete="off">
            <button type="button" onclick="closeSearch()" aria-label="Close search" style="font-size:20px;line-height:1;color:#6c6762;">&times;</button>
        </form>
        <div id="searchResults" class="search-results hidden"></div>
    </div>

    <!-- MOBILE NAV DRAWER -->
    <div id="mobileOverlay" class="drawer-overlay" onclick="closeMobileNav()"></div>
    <aside id="mobileDrawer" class="mobile-drawer" aria-label="Menu Mobile">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <a href="/" style="color:var(--ink);" aria-label="EURE Home">
                @include('customer.partials.eure-logo')
            </a>
            <button type="button" onclick="closeMobileNav()" aria-label="Tutup menu" style="font-size:22px;color:var(--ink);">&times;</button>
        </div>
        <ul class="mobile-nav-list">
            <li><a href="/katalog?koleksi=new-arrival">New Arrival</a></li>
            <li>
                <button type="button" onclick="toggleMobileSub()">
                    <span>Hijabs</span><span id="mobileSubIcon">+</span>
                </button>
                <ul id="mobileHijabsSub" class="mobile-sub">
                    <li><a href="/katalog?koleksi=all-hijabs" style="color:var(--wine);font-weight:500;">Shop All Hijabs</a></li>
                    @foreach($hijabCategories as $catName)
                        <li><a href="/katalog?kategori_nama={{ urlencode($catName) }}">{{ $catName }}</a></li>
                    @endforeach
                </ul>
            </li>
            <li><a href="/katalog?kategori_nama=Accessories">Accessories</a></li>
            <li><a href="/wishlist" onclick="return handleHeaderWishlistClick(event)">Wishlist</a></li>
            <li><a href="{{ $isLoggedIn ? '/profil' : '/masuk' }}" onclick="return handleHeaderProfileClick(event)">Profile</a></li>
        </ul>
    </aside>

    @if (session('success') || session('error'))
        <div class="eure-flash-wrap">
            @if (session('success'))
                <div class="eure-flash eure-flash--success" role="status">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup" style="font-size:18px;line-height:1;">&times;</button>
                </div>
            @endif
            @if (session('error'))
                <div class="eure-flash eure-flash--error" style="margin-top:8px;" role="alert">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup" style="font-size:18px;line-height:1;">&times;</button>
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
                    <a href="/" class="footer-brand-link" aria-label="EURE Home">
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
                        <li><button type="button" onclick="openInfoModal('terms')">Terms &amp; Conditions</button></li>
                        <li><button type="button" onclick="openInfoModal('privacy')">Privacy Policy</button></li>
                        <li><button type="button" onclick="openInfoModal('care')">Care Guide</button></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="social-links" aria-label="Social Media">
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" width="18" height="18" stroke-width="1.5" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
                        </svg>
                    </a>
                    <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="17" height="17" aria-hidden="true">
                            <path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3s-1.88.09-3.24-1.48Z"/>
                        </svg>
                    </a>
                </div>
                <p class="copyright">EURE.CO.ID | {{ date('Y') }} All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- QUICK VIEW MODAL -->
    <div id="qvOverlay" class="modal-backdrop" onclick="if(event.target===this) closeQuickView()">
        <div class="qv-dialog" role="dialog" aria-modal="true" aria-labelledby="qvTitle">
            <button type="button" class="modal-close" onclick="closeQuickView()" aria-label="Close">&times;</button>
            <div class="qv-media" id="qvMedia"></div>
            <div class="qv-body">
                <p class="qv-cat" id="qvCat"></p>
                <h2 class="qv-title" id="qvTitle"></h2>
                <p class="qv-price" id="qvPrice"></p>
                <div class="qv-specs" id="qvSpecs"></div>

                <div class="qv-qty-row" id="qvQtyWrap">
                    <div class="qty-stepper">
                        <button type="button" onclick="changeQvQty(-1)" aria-label="Decrease">&minus;</button>
                        <span id="qvQtyVal">1</span>
                        <button type="button" onclick="changeQvQty(1)" aria-label="Increase">+</button>
                    </div>
                    <span id="qvStockLabel" style="font-size:11px;color:var(--muted);">Ready stock</span>
                </div>

                <button type="button" id="qvAddBtn" class="btn-blush" onclick="addFromQuickView()">Add to Cart</button>
                <button type="button" id="qvWishBtn" class="btn-outline-wish" onclick="toggleWishlistFromQv()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M12 20.2s-7.2-4.55-9-9.1C1.7 7.8 3.9 4.8 7.1 4.8c1.9 0 3.6 1 4.9 2.55 1.3-1.55 3-2.55 4.9-2.55 3.2 0 5.4 3 4.1 6.3-1.8 4.55-9 9.1-9 9.1Z"/></svg>
                    <span id="qvWishText">Save to Wishlist</span>
                </button>
                <a id="qvFullLink" href="/katalog" style="display:block;text-align:center;margin-top:12px;font-size:11px;letter-spacing:0.08em;text-transform:uppercase;color:var(--muted);text-decoration:underline;text-underline-offset:3px;">Lihat Halaman Detail</a>
            </div>
        </div>
    </div>

    <!-- SLIDE-IN CART DRAWER -->
    <div id="cartOverlay" class="drawer-overlay" onclick="closeCart()"></div>
    <aside id="cartDrawer" class="cart-drawer" aria-label="Shopping Cart">
        <div class="cart-head">
            <h3>Cart <span class="cart-head-num" id="cartHeadNum">{{ $cartBadgeCount }}</span></h3>
            <button type="button" onclick="closeCart()" style="font-size:22px;color:var(--ink);" aria-label="Close cart">&times;</button>
        </div>

        <div class="shipping-meter" id="shippingMeter">
            <span id="shippingText">Gratis ongkir untuk belanja min. Rp 300.000,00</span>
            <div class="shipping-bar"><div class="shipping-fill" id="shippingFill"></div></div>
        </div>

        <div id="cartItems" class="cart-items"></div>

        <div id="cartFoot" class="cart-foot hidden">
            <div class="cart-subtotal">
                <span>Subtotal</span>
                <span id="cartSubtotal">Rp 0,00</span>
            </div>
            <p class="cart-pay-note">Pembayaran tersedia melalui QRIS &amp; BCA.</p>
            <button type="button" class="btn-wine" onclick="openCheckoutModal()">Checkout</button>
        </div>
    </aside>

    <!-- CHECKOUT MODAL (Connected to Real Laravel POST /checkout) -->
    <div id="checkoutOverlay" class="modal-backdrop" onclick="if(event.target===this) closeCheckoutModal()">
        <div class="simple-dialog" role="dialog" aria-modal="true" aria-labelledby="coModalTitle">
            <button type="button" class="modal-close" onclick="closeCheckoutModal()" aria-label="Close">&times;</button>

            <div id="checkoutFormView">
                <h3 class="dialog-title" id="coModalTitle">Checkout</h3>
                <p class="dialog-sub">Lengkapi detail pengiriman, kurir, dan metode pembayaran.</p>
                <p id="coErrorMsg" class="auth-error"></p>

                <form id="modalCheckoutForm" onsubmit="submitModalOrder(event)">
                    <div class="profile-form-grid">
                        <div class="field-group">
                            <label for="coName">Nama Penerima</label>
                            <input id="coName" type="text" required placeholder="Nama lengkap">
                        </div>
                        <div class="field-group">
                            <label for="coPhone">Nomor WhatsApp</label>
                            <input id="coPhone" type="tel" required placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                    <div class="field-group">
                        <label for="coAddress">Alamat Pengiriman</label>
                        <textarea id="coAddress" rows="2" required placeholder="Jalan, kecamatan, kota, kode pos"></textarea>
                    </div>
                    <div class="field-group">
                        <label for="coCourier">Kurir Pengiriman</label>
                        <select id="coCourier" onchange="updateCheckoutSummary()">
                            <option value="J&T Express">J&amp;T Express (2-4 hari kerja)</option>
                            <option value="Kurir Lokal Lombok">Kurir Lokal Lombok (1-2 hari kerja)</option>
                        </select>
                    </div>

                    <p style="font-size:11px;font-weight:500;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-deep);margin-top:8px;">Metode Pembayaran</p>
                    <div class="pay-options">
                        <button type="button" class="pay-option selected" id="payQris" onclick="selectModalPayment('QRIS Instant')">
                            <strong>QRIS</strong>
                            <span>Semua bank &amp; e-wallet</span>
                        </button>
                        <button type="button" class="pay-option" id="payBca" onclick="selectModalPayment('Transfer Virtual Account BCA')">
                            <strong>BCA</strong>
                            <span>Transfer / Virtual Account</span>
                        </button>
                    </div>

                    <div id="payDetailBox" class="pay-detail-box"></div>

                    <div style="border-top:1px solid var(--line-strong);padding-top:12px;margin-bottom:16px;">
                        <div class="detail-summary-row">
                            <span>Subtotal Produk</span>
                            <span id="coSubtotal" style="font-variant-numeric:tabular-nums;">Rp 0,00</span>
                        </div>
                        <div class="detail-summary-row">
                            <span>Ongkos Kirim</span>
                            <span id="coShipping" style="font-variant-numeric:tabular-nums;">Rp 0,00</span>
                        </div>
                        <div class="detail-summary-row total">
                            <span>Total Pembayaran</span>
                            <span id="coTotal">Rp 0,00</span>
                        </div>
                    </div>

                    <button type="submit" id="coSubmitBtn" class="btn-wine" style="border-radius:3px;">Buat Pesanan</button>
                </form>
            </div>

            <div id="checkoutSuccessView" class="hidden" style="text-align:center;padding:10px 0;">
                <h3 class="dialog-title">Pesanan Diterima</h3>
                <p class="dialog-sub" id="orderConfirmText"></p>
                <div id="orderPayInstruction" class="pay-detail-box" style="text-align:left;"></div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <a id="coPaymentPageLink" href="/pesanan-saya" class="btn-wine" style="border-radius:3px;">Halaman Pembayaran</a>
                    <a href="/pesanan-saya" class="btn-order-outline" style="width:100%;padding:12px;">Lihat Riwayat Pesanan</a>
                </div>
            </div>
        </div>
    </div>

    <!-- SIGN IN / REGISTER MODAL (Connected to Real Laravel POST /masuk & POST /daftar) -->
    <div id="signInOverlay" class="modal-backdrop" onclick="if(event.target===this) closeSignIn()">
        <div class="simple-dialog" style="max-width:440px;text-align:center;" role="dialog" aria-modal="true" aria-label="Sign In atau Buat Akun">
            <button type="button" class="modal-close" onclick="closeSignIn()" aria-label="Close">&times;</button>
            <div style="display:flex;justify-content:center;color:var(--wine);margin-bottom:20px;">
                @include('customer.partials.eure-logo')
            </div>

            <div id="authNotice" class="auth-notice hidden"></div>

            <div class="auth-tabs" role="tablist">
                <button type="button" id="authTabLogin" class="auth-tab active" role="tab" onclick="switchAuthMode('login')">Sign In</button>
                <button type="button" id="authTabRegister" class="auth-tab" role="tab" onclick="switchAuthMode('register')">Create Account</button>
            </div>

            <p id="authError" class="auth-error"></p>

            <form id="modalLoginForm" onsubmit="handleModalLogin(event)">
                <div class="field-group" style="text-align:left;">
                    <label for="modalLoginEmail">Email</label>
                    <input id="modalLoginEmail" type="email" required placeholder="nama@email.com" autocomplete="email">
                </div>
                <div class="field-group" style="text-align:left;">
                    <label for="modalLoginPassword">Password</label>
                    <div class="pw-wrap">
                        <input id="modalLoginPassword" type="password" required minlength="8" placeholder="Masukkan kata sandi" autocomplete="current-password">
                        <button type="button" class="pw-toggle" onclick="toggleModalPw('modalLoginPassword', this)">Lihat</button>
                    </div>
                </div>
                <div style="text-align:right;margin:-8px 0 14px;font-size:11.5px;">
                    <a href="{{ route('customer.password.forgot') }}" style="color:var(--muted);text-decoration:underline;text-underline-offset:3px;">Lupa kata sandi?</a>
                </div>
                <button type="submit" id="modalLoginSubmit" class="btn-wine" style="margin-top:6px;">Sign In</button>
                <p class="auth-switch">Belum punya akun? <button type="button" onclick="switchAuthMode('register')">Daftar di sini</button></p>
            </form>

            <form id="modalRegisterForm" class="hidden" onsubmit="handleModalRegister(event)">
                <div class="field-group" style="text-align:left;">
                    <label for="modalRegName">Nama Lengkap</label>
                    <input id="modalRegName" type="text" required placeholder="Nama lengkap Anda" autocomplete="name">
                </div>
                <div class="field-group" style="text-align:left;">
                    <label for="modalRegEmail">Email</label>
                    <input id="modalRegEmail" type="email" required placeholder="nama@email.com" autocomplete="email">
                </div>
                <div class="field-group" style="text-align:left;">
                    <label for="modalRegPhone">Nomor WhatsApp</label>
                    <input id="modalRegPhone" type="tel" required placeholder="08xxxxxxxxxx" autocomplete="tel">
                </div>
                <div class="field-group" style="text-align:left;">
                    <label for="modalRegPassword">Password</label>
                    <div class="pw-wrap">
                        <input id="modalRegPassword" type="password" required minlength="8" placeholder="Min. 8 karakter" autocomplete="new-password">
                        <button type="button" class="pw-toggle" onclick="toggleModalPw('modalRegPassword', this)">Lihat</button>
                    </div>
                </div>
                <div class="field-group" style="text-align:left;">
                    <label for="modalRegPasswordConfirm">Konfirmasi Password</label>
                    <input id="modalRegPasswordConfirm" type="password" required minlength="8" placeholder="Ulangi password" autocomplete="new-password">
                </div>
                <button type="submit" id="modalRegSubmit" class="btn-wine" style="margin-top:6px;">Create Account</button>
                <p class="auth-switch">Sudah punya akun? <button type="button" onclick="switchAuthMode('login')">Masuk di sini</button></p>
            </form>
        </div>
    </div>

    <!-- FOOTER INFO MODAL -->
    <div id="infoOverlay" class="modal-backdrop" onclick="if(event.target===this) closeInfoModal()">
        <div class="simple-dialog" role="dialog" aria-modal="true" aria-labelledby="infoTitle">
            <button type="button" class="modal-close" onclick="closeInfoModal()" aria-label="Close">&times;</button>
            <h3 class="dialog-title" id="infoTitle"></h3>
            <div id="infoContent" style="font-size:13px;color:var(--ink);line-height:1.8;margin-top:12px;"></div>
        </div>
    </div>

    <!-- TOAST -->
    <div id="toast" class="toast" role="status" aria-live="polite"></div>

    <script>
        window.EURE = (() => {
            const PRODUCTS = @json($headerSearchCatalog ?? []);
            const QRIS_IMAGE_URL = @json(asset(config('qris.image')));
            let csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            let currentUser = @json($currentCustomerJson ?? null);
            let wishlistIds = new Set((@json($wishlistedProductIds ?? [])).map(Number));
            let cartItems = @json($headerCartItems ?? []);
            let activeProduct = null;
            let qvQty = 1;
            let selectedModalPayment = 'QRIS Instant';
            let pendingAuthAction = null;

            const isHome = document.body.classList.contains('view-home');
            const header = document.getElementById('siteHeader');

            const formatIDR = (num) => 'Rp ' + Number(num || 0).toLocaleString('id-ID') + ',00';
            const escapeHtml = (str) => String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');

            const showToast = (msg) => {
                const el = document.getElementById('toast');
                if (!el) return;
                el.textContent = msg;
                el.classList.add('show');
                clearTimeout(window.__toastTimer);
                window.__toastTimer = setTimeout(() => el.classList.remove('show'), 2600);
            };

            const copyText = (val) => {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(val).catch(() => {});
                }
                showToast('Nomor berhasil disalin');
            };

            const jsonFetch = async (url, options = {}) => {
                const res = await fetch(url, {
                    credentials: 'same-origin',
                    ...options,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                        ...(options.headers || {}),
                    },
                });
                let data = {};
                try { data = await res.json(); } catch (_) {}
                return { ok: res.ok, status: res.status, data };
            };

            const updateHeaderSolid = () => {
                if (!header || !isHome) return;
                const open = document.getElementById('hijabsMega')?.classList.contains('open')
                    || document.getElementById('searchPanel')?.classList.contains('open');
                header.classList.toggle('solid', open || window.scrollY > 40);
            };

            const syncWishlistButtons = () => {
                const count = currentUser ? wishlistIds.size : 0;
                const badge = document.getElementById('wishlistCount');
                if (badge) {
                    badge.textContent = String(count);
                    badge.classList.toggle('empty', count === 0);
                }
                document.querySelectorAll('[data-wish-btn]').forEach((btn) => {
                    const id = Number(btn.getAttribute('data-wish-btn'));
                    const wished = Boolean(currentUser) && wishlistIds.has(id);
                    btn.classList.toggle('is-wished', wished);
                    btn.setAttribute('aria-label', wished ? 'Hapus dari wishlist' : 'Simpan ke wishlist');
                });
                if (activeProduct && document.getElementById('qvOverlay')?.classList.contains('open')) {
                    updateQvWishBtn();
                }
            };

            const syncCartUI = () => {
                const count = currentUser ? cartItems.reduce((s, i) => s + Number(i.qty || 0), 0) : 0;
                const subtotal = currentUser ? cartItems.reduce((s, i) => s + Number(i.price || 0) * Number(i.qty || 0), 0) : 0;

                const badge = document.getElementById('cartCount');
                if (badge) {
                    badge.textContent = String(count);
                    badge.classList.toggle('empty', count === 0);
                }
                const headNum = document.getElementById('cartHeadNum');
                if (headNum) headNum.textContent = String(count);

                const meter = document.getElementById('shippingMeter');
                const itemsEl = document.getElementById('cartItems');
                const footEl = document.getElementById('cartFoot');
                if (!meter || !itemsEl || !footEl) return;

                if (!currentUser) {
                    meter.classList.add('hidden');
                    footEl.classList.add('hidden');
                    itemsEl.innerHTML = `
                        <div class="cart-empty">
                            <h4>Sign in required</h4>
                            <p>Silakan masuk terlebih dahulu untuk menambahkan produk ke keranjang dan menyimpan pesanan Anda.</p>
                            <button type="button" class="btn-wine" style="max-width:220px;" onclick="openCartAuth()">Sign In</button>
                        </div>`;
                    return;
                }

                meter.classList.remove('hidden');
                const target = 300000;
                const pct = Math.min(100, (subtotal / target) * 100);
                const fill = document.getElementById('shippingFill');
                const shipText = document.getElementById('shippingText');
                if (fill) fill.style.width = `${pct}%`;
                if (shipText) {
                    shipText.textContent = subtotal >= target
                        ? 'Anda mendapatkan gratis ongkir.'
                        : `Tambah ${formatIDR(target - subtotal)} lagi untuk gratis ongkir.`;
                }

                if (cartItems.length === 0) {
                    footEl.classList.add('hidden');
                    itemsEl.innerHTML = `
                        <div class="cart-empty">
                            <h4>Your cart is empty</h4>
                            <p>Belum ada produk yang dipilih.</p>
                            <button type="button" class="btn-blush" style="max-width:220px;" onclick="closeCart()">Continue Shopping</button>
                        </div>`;
                } else {
                    footEl.classList.remove('hidden');
                    const subEl = document.getElementById('cartSubtotal');
                    if (subEl) subEl.textContent = formatIDR(subtotal);
                    itemsEl.innerHTML = cartItems.map((item) => `
                        <div class="cart-row">
                            <a href="${escapeHtml(item.url)}" class="cart-thumb">
                                <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" width="74" height="99" loading="lazy">
                            </a>
                            <div>
                                <div class="cart-row-top">
                                    <a href="${escapeHtml(item.url)}" class="cart-row-name">${escapeHtml(item.name)}</a>
                                    <div class="cart-row-price">${formatIDR(item.price * item.qty)}</div>
                                </div>
                                <div class="cart-row-cat">${escapeHtml(item.category)}</div>
                                <div class="cart-row-actions">
                                    <div class="cart-qty">
                                        <button type="button" onclick="updateDrawerCartQty(${item.id_keranjang}, ${item.qty - 1})" aria-label="Kurang">&minus;</button>
                                        <span>${item.qty}</span>
                                        <button type="button" onclick="updateDrawerCartQty(${item.id_keranjang}, ${item.qty + 1})" aria-label="Tambah">+</button>
                                    </div>
                                    <button type="button" class="cart-remove" onclick="removeDrawerCartItem(${item.id_keranjang})">Hapus</button>
                                </div>
                            </div>
                        </div>
                    `).join('');
                }
            };

            const requireAuth = (noticeMessage, callback) => {
                if (currentUser) {
                    if (callback) callback();
                    return true;
                }
                pendingAuthAction = callback || null;
                openSignIn('login', noticeMessage);
                return false;
            };

            // Mega menu
            window.toggleMegaMenu = (e) => {
                if (e) e.stopPropagation();
                closeSearch();
                const menu = document.getElementById('hijabsMega');
                const btn = document.getElementById('hijabsTrigger');
                if (!menu || !btn) return;
                const open = menu.classList.toggle('open');
                btn.setAttribute('aria-expanded', String(open));
                updateHeaderSolid();
            };

            window.closeMegaMenu = () => {
                document.getElementById('hijabsMega')?.classList.remove('open');
                document.getElementById('hijabsTrigger')?.setAttribute('aria-expanded', 'false');
                updateHeaderSolid();
            };

            // Mobile drawer
            window.openMobileNav = () => {
                document.getElementById('mobileDrawer')?.classList.add('open');
                document.getElementById('mobileOverlay')?.classList.add('open');
            };
            window.closeMobileNav = () => {
                document.getElementById('mobileDrawer')?.classList.remove('open');
                document.getElementById('mobileOverlay')?.classList.remove('open');
            };
            window.toggleMobileSub = () => {
                const sub = document.getElementById('mobileHijabsSub');
                const icon = document.getElementById('mobileSubIcon');
                if (!sub) return;
                const open = sub.classList.toggle('open');
                if (icon) icon.textContent = open ? '−' : '+';
            };

            // Header auth-aware links
            window.handleHeaderWishlistClick = (e) => {
                if (currentUser) return true;
                e.preventDefault();
                closeMobileNav();
                requireAuth('Silakan masuk terlebih dahulu untuk melihat wishlist Anda.', () => {
                    window.location.href = '/wishlist';
                });
                return false;
            };

            window.handleHeaderProfileClick = (e) => {
                if (currentUser) return true;
                e.preventDefault();
                closeMobileNav();
                requireAuth('Silakan masuk terlebih dahulu untuk melihat profil Anda.', () => {
                    window.location.href = '/profil';
                });
                return false;
            };

            // Live search
            window.toggleSearch = () => {
                const panel = document.getElementById('searchPanel');
                if (!panel) return;
                if (panel.classList.contains('open')) {
                    closeSearch();
                } else {
                    closeMegaMenu();
                    document.getElementById('searchBackdrop')?.classList.add('open');
                    panel.classList.add('open');
                    updateHeaderSolid();
                    const inp = document.getElementById('searchInput');
                    if (inp) {
                        renderSearchResults(inp.value.trim().toLowerCase());
                        setTimeout(() => inp.focus(), 80);
                    }
                }
            };

            window.closeSearch = () => {
                document.getElementById('searchBackdrop')?.classList.remove('open');
                document.getElementById('searchPanel')?.classList.remove('open', 'has-query');
                updateHeaderSolid();
            };

            const renderSearchResults = (q) => {
                const panel = document.getElementById('searchPanel');
                const resultsEl = document.getElementById('searchResults');
                if (!panel || !resultsEl) return;
                if (!q) {
                    panel.classList.remove('has-query');
                    resultsEl.classList.add('hidden');
                    resultsEl.innerHTML = '';
                    return;
                }
                const matches = PRODUCTS.filter(
                    (p) => p.name.toLowerCase().includes(q) || p.category.toLowerCase().includes(q)
                ).slice(0, 4);
                panel.classList.add('has-query');
                resultsEl.classList.remove('hidden');
                resultsEl.innerHTML = matches.length
                    ? matches.map((p) => `
                        <button type="button" class="search-card" onclick="closeSearch(); openQuickView(${p.id})">
                            <div class="search-card-media">
                                <img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" width="240" height="320" loading="lazy">
                            </div>
                            <div class="search-card-name">${escapeHtml(p.name)}</div>
                            <div class="search-card-price">${formatIDR(p.price)}</div>
                        </button>
                    `).join('')
                    : `<p style="grid-column:1/-1;font-size:12.5px;color:var(--muted);padding:6px 0;">Produk tidak ditemukan.</p>`;
            };

            document.getElementById('searchInput')?.addEventListener('input', (e) => {
                renderSearchResults(e.target.value.trim().toLowerCase());
            });

            // Quick View Modal
            const updateQvWishBtn = () => {
                const btn = document.getElementById('qvWishBtn');
                const txt = document.getElementById('qvWishText');
                if (!activeProduct || !btn || !txt) return;
                const wished = Boolean(currentUser) && wishlistIds.has(activeProduct.id);
                btn.classList.toggle('is-wished', wished);
                txt.textContent = wished ? 'Saved in Wishlist' : 'Save to Wishlist';
            };

            window.openQuickView = (id) => {
                const p = PRODUCTS.find((x) => x.id === Number(id));
                if (!p) {
                    window.location.href = '/produk/' + id;
                    return;
                }
                activeProduct = p;
                qvQty = 1;
                const media = document.getElementById('qvMedia');
                if (media) {
                    media.innerHTML = `<img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" width="768" height="1152">`;
                }
                document.getElementById('qvCat').textContent = p.category;
                document.getElementById('qvTitle').textContent = p.name;
                document.getElementById('qvPrice').textContent = formatIDR(p.price);
                document.getElementById('qvSpecs').textContent = p.spec;
                document.getElementById('qvQtyVal').textContent = '1';
                const fullLink = document.getElementById('qvFullLink');
                if (fullLink) fullLink.href = p.url;

                const btn = document.getElementById('qvAddBtn');
                const qtyWrap = document.getElementById('qvQtyWrap');
                const stockLbl = document.getElementById('qvStockLabel');
                if (p.inStock) {
                    btn.disabled = false;
                    btn.textContent = 'Add to Cart';
                    qtyWrap.classList.remove('hidden');
                    if (stockLbl) stockLbl.textContent = p.stock ? `Ready stock (${p.stock} pcs)` : 'Ready stock';
                } else {
                    btn.disabled = true;
                    btn.textContent = 'Sold Out';
                    qtyWrap.classList.add('hidden');
                }
                updateQvWishBtn();
                document.getElementById('qvOverlay')?.classList.add('open');
            };

            window.closeQuickView = () => {
                document.getElementById('qvOverlay')?.classList.remove('open');
            };

            window.changeQvQty = (delta) => {
                const max = activeProduct?.stock ? Math.max(1, activeProduct.stock) : 99;
                qvQty = Math.min(max, Math.max(1, qvQty + delta));
                document.getElementById('qvQtyVal').textContent = String(qvQty);
            };

            window.toggleWishlist = (id) => {
                requireAuth('Silakan masuk terlebih dahulu untuk menyimpan produk ke wishlist.', async () => {
                    const { ok, data } = await jsonFetch(`/wishlist/${id}`, { method: 'POST' });
                    if (!ok) {
                        showToast('Gagal memperbarui wishlist');
                        return;
                    }
                    if (data.wishlisted) wishlistIds.add(Number(id));
                    else wishlistIds.delete(Number(id));
                    syncWishlistButtons();
                    window.dispatchEvent(new CustomEvent('eure:wishlist-changed', {
                        detail: { id: Number(id), wishlisted: Boolean(data.wishlisted), count: wishlistIds.size },
                    }));
                    showToast(data.message || 'Wishlist diperbarui');
                });
            };

            window.toggleWishlistFromQv = () => {
                if (!activeProduct) return;
                toggleWishlist(activeProduct.id);
            };

            const addProductToCart = async (id, qty) => {
                const { ok, data } = await jsonFetch(`/keranjang/${id}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ quantity: qty }),
                });
                if (!ok) {
                    showToast(data.message || 'Gagal menambahkan ke keranjang');
                    return false;
                }
                cartItems = data.items || [];
                syncCartUI();
                showToast(data.message || 'Ditambahkan ke keranjang');
                return true;
            };

            window.addFromQuickView = () => {
                if (!activeProduct || !activeProduct.inStock) return;
                const targetId = activeProduct.id;
                const qty = qvQty;
                requireAuth('Silakan masuk terlebih dahulu untuk menambahkan produk ke keranjang.', async () => {
                    if (await addProductToCart(targetId, qty)) {
                        closeQuickView();
                        openCart();
                    }
                });
            };

            window.quickAdd = (id) => {
                requireAuth('Silakan masuk terlebih dahulu untuk menambahkan produk ke keranjang.', async () => {
                    if (await addProductToCart(id, 1)) {
                        openCart();
                    }
                });
            };

            // Cart Drawer
            window.openCart = () => {
                closeMegaMenu();
                closeSearch();
                syncCartUI();
                document.getElementById('cartOverlay')?.classList.add('open');
                document.getElementById('cartDrawer')?.classList.add('open');
            };

            window.closeCart = () => {
                document.getElementById('cartOverlay')?.classList.remove('open');
                document.getElementById('cartDrawer')?.classList.remove('open');
            };

            window.openCartAuth = () => {
                closeCart();
                openSignIn('login', 'Silakan masuk terlebih dahulu untuk mengakses keranjang belanja.');
            };

            window.updateDrawerCartQty = async (cartId, nextQty) => {
                if (!currentUser) return;
                if (nextQty <= 0) {
                    return removeDrawerCartItem(cartId);
                }
                const { ok, data } = await jsonFetch('/keranjang', {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ items: { [cartId]: nextQty } }),
                });
                if (ok && data.items) {
                    cartItems = data.items;
                    syncCartUI();
                }
            };

            window.removeDrawerCartItem = async (cartId) => {
                if (!currentUser) return;
                const { ok, data } = await jsonFetch(`/keranjang/${cartId}`, { method: 'DELETE' });
                if (ok && data.items) {
                    cartItems = data.items;
                    syncCartUI();
                    showToast('Produk dihapus dari keranjang');
                }
            };

            // Checkout Modal
            window.selectModalPayment = (method) => {
                selectedModalPayment = method;
                document.getElementById('payQris')?.classList.toggle('selected', method === 'QRIS Instant');
                document.getElementById('payBca')?.classList.toggle('selected', method === 'Transfer Virtual Account BCA');
                const box = document.getElementById('payDetailBox');
                if (!box) return;
                if (method === 'QRIS Instant') {
                    box.innerHTML = `
                        <strong style="font-size:11.5px;letter-spacing:0.06em;text-transform:uppercase;">QRIS Instan</strong>
                        <p style="margin-top:4px;color:var(--muted);line-height:1.6;">
                            Kode QRIS resmi EURE akan ditampilkan setelah pesanan dibuat. Berlaku untuk semua mobile banking &amp; e-wallet berlogo QRIS.
                        </p>`;
                } else {
                    box.innerHTML = `
                        <strong style="font-size:11.5px;letter-spacing:0.06em;text-transform:uppercase;">Transfer / Virtual Account BCA</strong>
                        <div class="va-number">80777 0812 3456 7890</div>
                        <p style="color:var(--muted);margin-bottom:6px;">a.n. EURE Official (myBCA, BCA mobile, KlikBCA, ATM BCA)</p>
                        <button type="button" class="copy-link" onclick="copyText('80777081234567890')">Salin nomor rekening / VA</button>`;
                }
            };

            window.updateCheckoutSummary = () => {
                const subtotal = cartItems.reduce((s, i) => s + Number(i.price) * Number(i.qty), 0);
                const courier = document.getElementById('coCourier')?.value || 'J&T Express';
                const shippingFee = subtotal >= 300000 ? 0 : (courier === 'Kurir Lokal Lombok' ? 10000 : 35000);
                const total = subtotal + shippingFee;
                document.getElementById('coSubtotal').textContent = formatIDR(subtotal);
                document.getElementById('coShipping').textContent = shippingFee === 0 ? 'Gratis' : formatIDR(shippingFee);
                document.getElementById('coTotal').textContent = formatIDR(total);
            };

            window.openCheckoutModal = () => {
                requireAuth('Silakan masuk terlebih dahulu untuk melanjutkan checkout.', () => {
                    if (cartItems.length === 0) return;
                    document.getElementById('coName').value = currentUser.nama || '';
                    document.getElementById('coPhone').value = currentUser.no_hp || '';
                    document.getElementById('coAddress').value = currentUser.alamat || '';
                    document.getElementById('coErrorMsg').textContent = '';
                    document.getElementById('checkoutFormView').classList.remove('hidden');
                    document.getElementById('checkoutSuccessView').classList.add('hidden');
                    selectModalPayment(selectedModalPayment);
                    updateCheckoutSummary();
                    closeCart();
                    document.getElementById('checkoutOverlay')?.classList.add('open');
                });
            };

            window.closeCheckoutModal = () => {
                document.getElementById('checkoutOverlay')?.classList.remove('open');
            };

            window.submitModalOrder = async (e) => {
                e.preventDefault();
                const errEl = document.getElementById('coErrorMsg');
                const submitBtn = document.getElementById('coSubmitBtn');
                errEl.textContent = '';
                submitBtn.disabled = true;
                submitBtn.textContent = 'Memproses...';

                const payload = {
                    nama_penerima: document.getElementById('coName').value.trim(),
                    no_hp_penerima: document.getElementById('coPhone').value.trim(),
                    alamat_pengiriman: document.getElementById('coAddress').value.trim(),
                    kurir: document.getElementById('coCourier').value,
                    metode_pembayaran: selectedModalPayment,
                };

                const { ok, data } = await jsonFetch('/checkout', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload),
                });

                submitBtn.disabled = false;
                submitBtn.textContent = 'Buat Pesanan';

                if (!ok || !data.ok) {
                    errEl.textContent = data.message || 'Gagal membuat pesanan. Periksa kembali data Anda.';
                    return;
                }

                const o = data.order;
                cartItems = [];
                syncCartUI();

                document.getElementById('orderConfirmText').textContent =
                    `Terima kasih, ${o.nama_penerima}. Nomor pesanan ${o.kode_pesanan} sebesar ${formatIDR(o.total_harga)} telah dibuat.`;
                const payLink = document.getElementById('coPaymentPageLink');
                if (payLink) payLink.href = o.payment_url;

                const instr = document.getElementById('orderPayInstruction');
                if (o.metode_pembayaran === 'QRIS Instant') {
                    instr.innerHTML = `
                        <div style="text-align:center;">
                            <img src="${escapeHtml(o.qris_image || QRIS_IMAGE_URL)}" alt="QRIS EURE" width="312" height="355" class="qr-real-img">
                            <p style="color:var(--muted);font-size:11.5px;">Scan kode QRIS EURE di atas menggunakan aplikasi pembayaran Anda dalam 1x24 jam, atau selesaikan melalui halaman pembayaran.</p>
                        </div>`;
                } else {
                    instr.innerHTML = `
                        <p style="font-size:11.5px;color:var(--muted);">Selesaikan pembayaran melalui <strong>Transfer Bank BCA</strong> ke:</p>
                        <div class="va-number">80777 0812 3456 7890</div>
                        <p style="font-size:11.5px;color:var(--muted);">a.n. EURE Official &bull; Batas bayar 1x24 jam.</p>
                        <button type="button" class="copy-link" style="margin-top:6px;" onclick="copyText('80777081234567890')">Salin nomor</button>`;
                }

                document.getElementById('checkoutFormView').classList.add('hidden');
                document.getElementById('checkoutSuccessView').classList.remove('hidden');
            };

            // Auth Modal
            window.switchAuthMode = (mode) => {
                const isLogin = mode === 'login';
                document.getElementById('authTabLogin')?.classList.toggle('active', isLogin);
                document.getElementById('authTabRegister')?.classList.toggle('active', !isLogin);
                document.getElementById('modalLoginForm')?.classList.toggle('hidden', !isLogin);
                document.getElementById('modalRegisterForm')?.classList.toggle('hidden', isLogin);
                document.getElementById('authError').textContent = '';
            };

            window.toggleModalPw = (inputId, btn) => {
                const input = document.getElementById(inputId);
                if (!input) return;
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                btn.textContent = isHidden ? 'Tutup' : 'Lihat';
            };

            window.openSignIn = (mode = 'login', notice = '') => {
                switchAuthMode(mode);
                const noticeEl = document.getElementById('authNotice');
                if (notice) {
                    noticeEl.textContent = notice;
                    noticeEl.classList.remove('hidden');
                } else {
                    noticeEl.textContent = '';
                    noticeEl.classList.add('hidden');
                }
                document.getElementById('signInOverlay')?.classList.add('open');
            };

            window.closeSignIn = () => {
                document.getElementById('signInOverlay')?.classList.remove('open');
                document.getElementById('authError').textContent = '';
                pendingAuthAction = null;
            };

            const finishModalAuth = async (userObj, newCsrf, message) => {
                currentUser = userObj;
                if (newCsrf) {
                    csrfToken = newCsrf;
                    document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', newCsrf);
                }
                document.getElementById('accountDot')?.classList.add('visible');
                document.getElementById('signInOverlay')?.classList.remove('open');

                // Hydrate cart from DB
                const cartRes = await jsonFetch('/keranjang', { method: 'GET' });
                if (cartRes.ok && cartRes.data.items) {
                    cartItems = cartRes.data.items;
                }
                syncCartUI();
                syncWishlistButtons();
                showToast(message || `Selamat datang, ${userObj.nama}`);

                const action = pendingAuthAction;
                pendingAuthAction = null;
                if (action) {
                    action();
                } else {
                    window.location.reload();
                }
            };

            window.handleModalLogin = async (e) => {
                e.preventDefault();
                const errEl = document.getElementById('authError');
                const btn = document.getElementById('modalLoginSubmit');
                errEl.textContent = '';
                btn.disabled = true;

                const { ok, data } = await jsonFetch('/masuk', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        email: document.getElementById('modalLoginEmail').value.trim(),
                        password: document.getElementById('modalLoginPassword').value,
                    }),
                });
                btn.disabled = false;

                if (!ok || !data.ok) {
                    errEl.textContent = data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'Email atau kata sandi tidak sesuai.');
                    return;
                }
                await finishModalAuth(data.user, data.csrf, data.message);
            };

            window.handleModalRegister = async (e) => {
                e.preventDefault();
                const errEl = document.getElementById('authError');
                const btn = document.getElementById('modalRegSubmit');
                const password = document.getElementById('modalRegPassword').value;
                const confirmPw = document.getElementById('modalRegPasswordConfirm').value;
                if (password !== confirmPw) {
                    errEl.textContent = 'Konfirmasi password tidak cocok.';
                    return;
                }
                errEl.textContent = '';
                btn.disabled = true;

                const { ok, data } = await jsonFetch('/daftar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        nama: document.getElementById('modalRegName').value.trim(),
                        email: document.getElementById('modalRegEmail').value.trim(),
                        no_hp: document.getElementById('modalRegPhone').value.trim(),
                        password,
                        password_confirmation: confirmPw,
                    }),
                });
                btn.disabled = false;

                if (!ok || !data.ok) {
                    errEl.textContent = data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'Pendaftaran gagal. Periksa kembali data Anda.');
                    return;
                }
                await finishModalAuth(data.user, data.csrf, data.message);
            };

            // Footer Info Modal
            const INFO_PAGES = {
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
                    html: '<p>&bull; Cuci tangan secara lembut menggunakan air dingin dan deterjen cair ringan.<br>&bull; Hindari memeras kuat atau menggunakan mesin pengering.<br>&bull; Jemur di tempat teduh tanpa paparan matahari langsung.<br>&bull; Setrika dengan suhu rendah pada sisi dalam kain, terutama untuk bahan viscose dan silk.</p>'
                }
            };

            window.openInfoModal = (key) => {
                const page = INFO_PAGES[key];
                if (!page) return;
                document.getElementById('infoTitle').textContent = page.title;
                document.getElementById('infoContent').innerHTML = page.html;
                document.getElementById('infoOverlay')?.classList.add('open');
            };

            window.closeInfoModal = () => {
                document.getElementById('infoOverlay')?.classList.remove('open');
            };

            window.showToast = showToast;
            window.copyText = copyText;
            window.formatIDR = formatIDR;

            document.addEventListener('click', (e) => {
                if (!e.target.closest('#hijabsMega') && !e.target.closest('#hijabsNavWrap')) {
                    closeMegaMenu();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') return;
                closeMegaMenu();
                closeSearch();
                closeQuickView();
                closeCart();
                closeCheckoutModal();
                closeSignIn();
                closeInfoModal();
                closeMobileNav();
                if (typeof window.closePaymentModal === 'function') window.closePaymentModal();
                if (typeof window.closeOrderDetail === 'function') window.closeOrderDetail();
                if (typeof window.closeReceiveConfirm === 'function') window.closeReceiveConfirm();
            });

            window.addEventListener('scroll', updateHeaderSolid, { passive: true });
            updateHeaderSolid();
            syncCartUI();
            syncWishlistButtons();

            return {
                jsonFetch,
                formatIDR,
                showToast,
                copyText,
                addProductToCart,
                clearWishlistState: () => {
                    wishlistIds.clear();
                    syncWishlistButtons();
                },
                qrisImageUrl: QRIS_IMAGE_URL,
                getCsrf: () => csrfToken,
            };
        })();
    </script>

    @include('customer.partials.chatbot')
</body>
</html>

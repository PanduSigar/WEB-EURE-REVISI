@extends('layouts.customer')

@section('content')
<!-- HERO SECTION -->
<section class="hero" id="top" aria-labelledby="heroTitle">
    <div class="hero-pane hero-pane-left" aria-hidden="true">
        <div class="fabric-grain"></div>
        <div class="hero-drape"></div>
    </div>
    <div class="hero-pane hero-pane-right">
        <img
            id="heroImg"
            class="hero-right-photo"
            src="{{ asset('images/hero-eure.png') }}"
            alt="EURE Hijab & Accessories Editorial"
            width="1366"
            height="768"
            fetchpriority="high"
        >
        <div class="fabric-grain" aria-hidden="true"></div>
    </div>
    <div class="hero-scrim" aria-hidden="true"></div>

    <div class="hero-content">
        <span class="hero-kicker" id="heroKicker">Edit {{ date('Y') }}</span>
        <h1 class="hero-title" id="heroTitle">quietly bold</h1>
        <a href="/katalog?koleksi=new-arrival" class="hero-btn">Shop Collection</a>
    </div>

    <div class="hero-dots" aria-label="Kontrol slide hero">
        <button type="button" class="hero-dot active" data-hero-slide="0" aria-label="Slide 1"></button>
        <button type="button" class="hero-dot" data-hero-slide="1" aria-label="Slide 2"></button>
    </div>
</section>

<!-- NEW ARRIVAL -->
<section class="section" id="new-arrivals" aria-labelledby="newArrivalsHeading">
    <div class="section-head">
        <h2 id="newArrivalsHeading" class="section-title">new arrival</h2>
        <a href="/katalog?koleksi=new-arrival" class="section-sublink">View All</a>
    </div>

    <div class="product-grid">
        @forelse($newArrivals as $product)
            @include('customer.partials.product-card', ['product' => $product])
        @empty
            <p style="grid-column: 1 / -1; color: var(--muted); font-size: 13px;">Belum ada produk baru saat ini.</p>
        @endforelse
    </div>
</section>

<!-- SHOP BY CATEGORIES -->
@php
    $shopCategories = [
        ['name' => 'Hijab Paris', 'photo' => 'images/products/eure-brown.jpg'],
        ['name' => 'Pashmina Viscose', 'photo' => 'images/products/eure-camel.jpg'],
        ['name' => 'Pashmina Kaos', 'photo' => 'images/products/eure-dusty-rose.jpg'],
        ['name' => 'Pashmina Instan', 'photo' => 'images/products/eure-black.jpg'],
        ['name' => 'Pashmina Bandana', 'photo' => 'images/products/eure-burgundy.jpg'],
        ['name' => 'Segiempat Paris', 'photo' => 'images/products/eure-camel.jpg'],
        ['name' => 'Accessories', 'photo' => 'images/products/eure-charcoal.jpg'],
    ];
@endphp

<section class="category-band" id="shop-categories" aria-labelledby="shopCategoriesHeading">
    <div class="section section-tight">
        <div class="section-head-center">
            <h2 id="shopCategoriesHeading" class="section-title">shop by categories</h2>
        </div>

        <div class="category-carousel-wrap">
            <button type="button" id="catPrevBtn" class="cat-nav-btn prev" aria-label="Kategori sebelumnya" disabled>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6"/>
                </svg>
            </button>

            <div id="categoryGrid" class="category-grid" aria-label="Daftar kategori produk">
                @foreach($shopCategories as $cat)
                    @php
                        $catPhoto = file_exists(public_path($cat['photo'])) ? $cat['photo'] : 'images/products/eure-brown.jpg';
                    @endphp
                    <a
                        href="/katalog?kategori_nama={{ urlencode($cat['name']) }}"
                        class="category-card"
                        aria-label="Lihat kategori {{ $cat['name'] }}"
                    >
                        <img
                            src="{{ asset($catPhoto) }}"
                            alt="{{ $cat['name'] }}"
                            width="768"
                            height="1152"
                            class="category-card-bg"
                            loading="lazy"
                            decoding="async"
                        >
                        <span class="category-card-scrim" aria-hidden="true"></span>
                        <span class="category-card-content">
                            <span class="category-card-name">{{ $cat['name'] }}</span>
                        </span>
                    </a>
                @endforeach
            </div>

            <button type="button" id="catNextBtn" class="cat-nav-btn next" aria-label="Kategori berikutnya">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 18 6-6-6-6"/>
                </svg>
            </button>
        </div>
    </div>
</section>

<!-- BEST SELLER -->
<section class="section" id="best-sellers" aria-labelledby="bestSellersHeading">
    <div class="section-head">
        <h2 id="bestSellersHeading" class="section-title">best seller</h2>
        <a href="/katalog?koleksi=best-seller" class="section-sublink">View All</a>
    </div>

    <div class="product-grid">
        @forelse($bestSellers as $product)
            @include('customer.partials.product-card', ['product' => $product])
        @empty
            <p style="grid-column: 1 / -1; color: var(--muted); font-size: 13px;">Belum ada produk best seller saat ini.</p>
        @endforelse
    </div>
</section>

<!-- ALL PRODUCTS -->
<section class="section" id="all-products" style="padding-top: 12px;" aria-labelledby="allProductsHeading">
    <div class="section-head">
        <h2 id="allProductsHeading" class="section-title">all products</h2>
        <a href="/katalog" class="section-sublink">View All</a>
    </div>

    <div class="product-grid">
        @forelse($allProducts as $product)
            @include('customer.partials.product-card', ['product' => $product])
        @empty
            <p style="grid-column: 1 / -1; color: var(--muted); font-size: 13px;">Belum ada produk tersedia saat ini.</p>
        @endforelse
    </div>
</section>

<!-- QUIET BRAND STATEMENT -->
<section class="editorial-note" aria-label="Pernyataan merek EURE">
    <p>Each shade is released as its own piece - thoughtful textures designed to drape effortlessly from morning to evening.</p>
    <small>EURE</small>
</section>

<script>
    (() => {
        // Hero slide switcher
        const slides = [
            { kicker: 'Edit {{ date('Y') }}', title: 'quietly bold' },
            { kicker: 'Signature Drop', title: 'everyday grace' }
        ];
        const heroKicker = document.getElementById('heroKicker');
        const heroTitle = document.getElementById('heroTitle');
        const heroDots = Array.from(document.querySelectorAll('[data-hero-slide]'));
        let activeSlide = 0;

        const setHeroSlide = (index) => {
            activeSlide = index % slides.length;
            if (heroKicker) heroKicker.textContent = slides[activeSlide].kicker;
            if (heroTitle) heroTitle.textContent = slides[activeSlide].title;
            heroDots.forEach((dot, idx) => dot.classList.toggle('active', idx === activeSlide));
        };

        heroDots.forEach((dot) => {
            dot.addEventListener('click', () => {
                setHeroSlide(Number(dot.dataset.heroSlide || 0));
            });
        });

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!reducedMotion && heroDots.length > 1) {
            window.setInterval(() => setHeroSlide(activeSlide + 1), 6500);
        }

        // Category horizontal carousel + drag-to-scroll
        const track = document.getElementById('categoryGrid');
        const prevBtn = document.getElementById('catPrevBtn');
        const nextBtn = document.getElementById('catNextBtn');

        if (track && prevBtn && nextBtn) {
            const updateNavState = () => {
                const maxScroll = track.scrollWidth - track.clientWidth;
                prevBtn.disabled = track.scrollLeft <= 4;
                nextBtn.disabled = track.scrollLeft >= maxScroll - 4;
            };

            const scrollStep = (dir) => {
                const card = track.querySelector('.category-card');
                const delta = card ? card.getBoundingClientRect().width + 18 : track.clientWidth * 0.75;
                track.scrollBy({ left: dir * delta, behavior: reducedMotion ? 'auto' : 'smooth' });
            };

            prevBtn.addEventListener('click', () => scrollStep(-1));
            nextBtn.addEventListener('click', () => scrollStep(1));
            track.addEventListener('scroll', updateNavState, { passive: true });
            window.addEventListener('resize', updateNavState);

            let isDown = false;
            let startX = 0;
            let startScroll = 0;
            let dragged = false;

            track.addEventListener('mousedown', (e) => {
                isDown = true;
                dragged = false;
                startX = e.pageX;
                startScroll = track.scrollLeft;
                track.classList.add('is-dragging');
            });

            window.addEventListener('mouseup', () => {
                if (!isDown) return;
                isDown = false;
                track.classList.remove('is-dragging');
            });

            track.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                const dx = e.pageX - startX;
                if (Math.abs(dx) > 5) dragged = true;
                track.scrollLeft = startScroll - dx;
            });

            track.addEventListener('click', (e) => {
                if (dragged) {
                    e.preventDefault();
                    dragged = false;
                }
            });

            updateNavState();
        }
    })();
</script>
@endsection

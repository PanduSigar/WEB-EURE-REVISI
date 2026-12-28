@extends('layouts.customer')

@section('content')
<!-- HERO SECTION (Exact 1:1 Match with index (10).html) -->
<section class="hero" id="top" aria-labelledby="heroTitle">
    <div class="hero-pane hero-pane-left" aria-hidden="true">
        <div class="fabric-grain"></div>
        <div class="hero-drape"></div>
    </div>
    <div class="hero-pane hero-pane-right">
        <img
            id="heroImg"
            class="hero-right-photo"
            src="{{ asset('images/hero-blushing-crocodile.jpg') }}"
            alt="Blushing Crocodile Editorial"
            width="494"
            height="742"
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

    <div class="hero-dots" aria-label="Hero slides">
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

    <div class="product-grid" id="newArrivalsGrid">
        @forelse($newArrivals as $product)
            @include('customer.partials.product-card', ['product' => $product])
        @empty
            <p style="grid-column: 1 / -1; color: var(--muted); font-size: 13px;">Belum ada produk baru saat ini.</p>
        @endforelse
    </div>
</section>

<!-- SHOP BY CATEGORIES (7 Categories Horizontal Scroll Carousel) -->
@php
    $shopCategories = [
        ['name' => 'Hijab Paris', 'swatch' => 'linear-gradient(155deg, #4f3a33 0%, #2f221e 100%)', 'photo' => null],
        ['name' => 'Pashmina Viscose', 'swatch' => 'linear-gradient(155deg, #a66c5c 0%, #6f4236 100%)', 'photo' => 'images/hero-blushing-crocodile.jpg'],
        ['name' => 'Pashmina Kaos', 'swatch' => 'linear-gradient(155deg, #c6bbb0 0%, #8e8277 100%)', 'photo' => null],
        ['name' => 'Pashmina Instan', 'swatch' => 'linear-gradient(155deg, #bc8f94 0%, #7d565b 100%)', 'photo' => null],
        ['name' => 'Pashmina Bandana', 'swatch' => 'linear-gradient(155deg, #525457 0%, #2e3032 100%)', 'photo' => null],
        ['name' => 'Segiempat Paris', 'swatch' => 'linear-gradient(155deg, #d7cec3 0%, #a5998c 100%)', 'photo' => null],
        ['name' => 'Accessories', 'swatch' => 'linear-gradient(155deg, #6d1830 0%, #410315 100%)', 'photo' => null],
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
                    <a
                        href="/katalog?kategori_nama={{ urlencode($cat['name']) }}"
                        class="category-card"
                        aria-label="Lihat kategori {{ $cat['name'] }}"
                    >
                        @if($cat['photo'])
                            <div class="category-card-bg">
                                <img
                                    src="{{ asset($cat['photo']) }}"
                                    alt="{{ $cat['name'] }}"
                                    width="494"
                                    height="742"
                                    style="width:100%;height:100%;object-fit:cover;object-position:center top;"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </div>
                        @else
                            <div class="category-card-bg" style="background: {{ $cat['swatch'] }};">
                                <div class="fabric-grain"></div>
                                <div class="swatch-fold"></div>
                            </div>
                        @endif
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

    <div class="product-grid" id="bestSellersGrid">
        @forelse($bestSellers as $product)
            @include('customer.partials.product-card', ['product' => $product])
        @empty
            <p style="grid-column: 1 / -1; color: var(--muted); font-size: 13px;">Belum ada produk best seller saat ini.</p>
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
        const slides = [
            { kicker: 'Edit {{ date('Y') }}', title: 'quietly bold' },
            { kicker: 'Signature Drop', title: 'blushing crocodile' }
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

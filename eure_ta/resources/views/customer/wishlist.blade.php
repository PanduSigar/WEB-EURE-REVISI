@extends('layouts.customer')

@section('title', 'Wishlist | EURE')

@section('content')
<section aria-labelledby="wishlistTitle">
    <div class="collection-header">
        <h1 class="section-title" id="wishlistTitle">wishlist</h1>

        <div class="collection-toolbar">
            <div class="toolbar-left">
                <span id="wishlistCount">{{ $items->count() }} Items</span>
            </div>

            @if($items->isNotEmpty())
                <div class="toolbar-right" role="search">
                    <label for="wishlistSearch" class="sr-only">Cari produk wishlist</label>
                    <input
                        type="search"
                        id="wishlistSearch"
                        class="toolbar-search-input"
                        placeholder="Cari di wishlist..."
                        autocomplete="off"
                    >
                    <select id="wishlistSort" class="toolbar-select" aria-label="Urutkan wishlist">
                        <option value="added">Sort: Terbaru</option>
                        <option value="name">Sort: Nama A-Z</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                    </select>
                </div>
            @endif
        </div>
    </div>

    <div class="section" style="padding-top: 28px; padding-bottom: 72px;">
        @if($items->isNotEmpty())
            <div class="product-grid" id="wishlistGrid">
                @foreach($items as $item)
                    @php
                        $product = $item->produk;
                        $productPhoto = ltrim($product->foto ?? '', '/');
                        if (!$productPhoto || $productPhoto === 'images/products/hijab-cokelat.png') {
                            $productPhoto = 'images/products/eure-brown.jpg';
                        }
                    @endphp
                    <article
                        class="product-card"
                        data-wishlist-card
                        data-name="{{ strtolower($product->nama_produk) }}"
                        data-category="{{ strtolower($product->kategori->nama_kategori ?? '') }}"
                        data-price="{{ $product->harga }}"
                        data-added="{{ $item->created_at?->timestamp ?? $loop->index }}"
                    >
                        <div class="product-media">
                            <a href="/produk/{{ $product->id_produk }}" class="product-media-link" aria-label="Lihat {{ $product->nama_produk }}">
                                <img
                                    src="{{ asset($productPhoto) }}"
                                    alt="{{ $product->nama_produk }}"
                                    width="768"
                                    height="1152"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </a>

                            <form action="/wishlist/{{ $product->id_produk }}" method="POST" class="wish-card-form">
                                @csrf
                                <button
                                    type="submit"
                                    class="wish-card-btn is-wished"
                                    aria-label="Hapus {{ $product->nama_produk }} dari wishlist"
                                    title="Hapus dari Wishlist"
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                        <path d="M12 20.2s-7.2-4.55-9-9.1C1.7 7.8 3.9 4.8 7.1 4.8c1.9 0 3.6 1 4.9 2.55 1.3-1.55 3-2.55 4.9-2.55 3.2 0 5.4 3 4.1 6.3-1.8 4.55-9 9.1-9 9.1Z"/>
                                    </svg>
                                </button>
                            </form>

                            <form action="/keranjang/{{ $product->id_produk }}" method="POST" class="quick-add-form">
                                @csrf
                                <button type="submit" class="quick-add-btn" aria-label="Tambahkan {{ $product->nama_produk }} ke keranjang">
                                    + Keranjang
                                </button>
                            </form>
                        </div>

                        <div class="product-meta">
                            <a href="/produk/{{ $product->id_produk }}" class="product-title">{{ $product->nama_produk }}</a>
                            <p class="product-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="state-empty hidden" id="wishlistNoResults">
                <h2>Produk tidak ditemukan</h2>
                <p>Tidak ada item di wishlist Anda yang cocok dengan kata kunci tersebut.</p>
            </div>
        @else
            <div class="state-empty">
                <h2>Your wishlist is empty</h2>
                <p>Simpan hijab dan aksesori favorit Anda agar mudah ditemukan kembali.</p>
                <a href="/katalog?koleksi=new-arrival" class="btn-blush" style="max-width: 240px;">Shop Collection</a>
            </div>
        @endif
    </div>
</section>

<script>
    (() => {
        const wishlistGrid = document.getElementById('wishlistGrid');
        const wishlistSearch = document.getElementById('wishlistSearch');
        const wishlistSort = document.getElementById('wishlistSort');
        const wishlistCount = document.getElementById('wishlistCount');
        const wishlistNoResults = document.getElementById('wishlistNoResults');

        const updateWishlist = () => {
            if (!wishlistGrid) return;
            const query = (wishlistSearch?.value || '').trim().toLowerCase();
            const cards = Array.from(wishlistGrid.querySelectorAll('[data-wishlist-card]'));
            let visibleCount = 0;

            cards.forEach((card) => {
                const matches = !query ||
                    card.dataset.name.includes(query) ||
                    card.dataset.category.includes(query);
                card.classList.toggle('hidden', !matches);
                if (matches) visibleCount += 1;
            });

            if (wishlistCount) wishlistCount.textContent = `${visibleCount} Items`;
            if (wishlistNoResults) wishlistNoResults.classList.toggle('hidden', visibleCount !== 0);

            const sort = wishlistSort?.value || 'added';
            cards.sort((a, b) => {
                if (sort === 'name') return a.dataset.name.localeCompare(b.dataset.name);
                if (sort === 'price-low') return Number(a.dataset.price) - Number(b.dataset.price);
                if (sort === 'price-high') return Number(b.dataset.price) - Number(a.dataset.price);
                return Number(b.dataset.added) - Number(a.dataset.added);
            }).forEach((card) => wishlistGrid.appendChild(card));
        };

        wishlistSearch?.addEventListener('input', updateWishlist);
        wishlistSort?.addEventListener('change', updateWishlist);
    })();
</script>
@endsection

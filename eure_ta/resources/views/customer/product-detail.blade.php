@extends('layouts.customer')

@section('title', $product->nama_produk . ' | EURE')

@section('content')
@php
    $productPhoto = ltrim($product->foto ?? '', '/');
    if (!$productPhoto || $productPhoto === 'images/products/hijab-cokelat.png') {
        $productPhoto = 'images/products/eure-brown.jpg';
    }
    $categoryName = $product->kategori->nama_kategori ?? 'Koleksi';
    $material = str_contains(strtolower($categoryName), 'viscose')
        ? 'Premium viscose'
        : (str_contains(strtolower($categoryName), 'instan')
            ? 'Premium jersey stretch'
            : (str_contains(strtolower($categoryName), 'kaos') ? 'Premium kaos jersey' : 'Premium voal'));
    $stock = (int) $product->stokPlatform->sum('jumlah_stok');
    $isWished = in_array($product->id_produk, $wishlistedProductIds ?? [], false);
@endphp

<div class="pdp-shell">
    <nav aria-label="Breadcrumb" class="eure-breadcrumb">
        <a href="/">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="/katalog">Katalog</a>
        @if(!empty($product->kategori))
            <span aria-hidden="true">/</span>
            <a href="/katalog?kategori_nama={{ urlencode($categoryName) }}">{{ $categoryName }}</a>
        @endif
        <span aria-hidden="true">/</span>
        <span aria-current="page">{{ $product->nama_produk }}</span>
    </nav>

    <div class="pdp-grid">
        <div class="pdp-gallery">
            <img
                src="{{ asset($productPhoto) }}"
                alt="{{ $product->nama_produk }}"
                width="768"
                height="1152"
                fetchpriority="high"
            >
        </div>

        <div class="pdp-info">
            <p class="pdp-cat">{{ $categoryName }}</p>
            <h1 class="pdp-title">{{ $product->nama_produk }}</h1>
            <div class="pdp-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>

            <p class="pdp-stock {{ $stock > 0 ? 'is-available' : 'is-empty' }}">
                @if($stock > 0)
                    Stok tersedia: {{ $stock }} pcs
                @else
                    Stok sedang habis
                @endif
            </p>

            <div class="pdp-desc">
                <h2>Detail Produk</h2>
                <p>{{ $product->deskripsi ?: 'Produk EURE dengan desain minimalis, nyaman digunakan, dan mudah dipadukan untuk aktivitas sehari-hari.' }}</p>
            </div>

            <dl class="pdp-specs">
                <div>
                    <dt>Bahan</dt>
                    <dd>{{ $material }}</dd>
                </div>
                <div>
                    <dt>Ukuran</dt>
                    <dd>All size</dd>
                </div>
            </dl>

            <div class="pdp-actions-row">
                <div class="qty-stepper" aria-label="Pemilih jumlah">
                    <button type="button" id="quantity-minus" aria-label="Kurangi jumlah" {{ $stock <= 0 ? 'disabled' : '' }}>&minus;</button>
                    <output id="quantity-value" aria-live="polite">1</output>
                    <button type="button" id="quantity-plus" aria-label="Tambah jumlah" {{ $stock <= 0 ? 'disabled' : '' }}>+</button>
                </div>

                <form action="/keranjang/{{ $product->id_produk }}" method="POST" id="add-to-cart-form" style="flex: 1;">
                    @csrf
                    <input type="hidden" name="quantity" id="cart-quantity" value="1">
                    <button type="submit" class="btn-blush" {{ $stock <= 0 ? 'disabled' : '' }}>
                        <span>{{ $stock > 0 ? 'Tambah ke Keranjang' : 'Sold Out' }}</span>
                    </button>
                </form>
            </div>

            <form action="/keranjang/{{ $product->id_produk }}" method="POST" id="buy-now-form" style="margin-top: 10px;">
                @csrf
                <input type="hidden" name="quantity" id="buy-quantity" value="1">
                <input type="hidden" name="buy_now" value="1">
                <button type="submit" class="btn-wine" {{ $stock <= 0 ? 'disabled' : '' }}>
                    <span>Beli Sekarang / Checkout</span>
                </button>
            </form>

            <form action="/wishlist/{{ $product->id_produk }}" method="POST" style="margin-top: 10px;">
                @csrf
                <button
                    type="submit"
                    class="btn-outline-wish {{ $isWished ? 'is-wished' : '' }}"
                    aria-label="{{ $isWished ? 'Hapus ' . $product->nama_produk . ' dari wishlist' : 'Simpan ' . $product->nama_produk . ' ke wishlist' }}"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M12 20.2s-7.2-4.55-9-9.1C1.7 7.8 3.9 4.8 7.1 4.8c1.9 0 3.6 1 4.9 2.55 1.3-1.55 3-2.55 4.9-2.55 3.2 0 5.4 3 4.1 6.3-1.8 4.55-9 9.1-9 9.1Z"/>
                    </svg>
                    <span>{{ $isWished ? 'Tersimpan di Wishlist' : 'Simpan ke Wishlist' }}</span>
                </button>
            </form>
        </div>
    </div>

    @if($recommendations->isNotEmpty())
        <section class="pdp-recommendations" aria-labelledby="recommendations-title">
            <div class="section-head">
                <h2 id="recommendations-title" class="section-title">you may also like</h2>
                <a href="/katalog" class="section-sublink">View All</a>
            </div>
            <div class="product-grid">
                @foreach($recommendations as $recommendation)
                    @include('customer.partials.product-card', ['product' => $recommendation])
                @endforeach
            </div>
        </section>
    @endif
</div>

<script>
    (() => {
        const output = document.getElementById('quantity-value');
        const cartQuantity = document.getElementById('cart-quantity');
        const buyQuantity = document.getElementById('buy-quantity');
        const maxStock = {{ max($stock, 1) }};
        let quantity = 1;

        const render = () => {
            if (output) output.textContent = quantity;
            if (cartQuantity) cartQuantity.value = quantity;
            if (buyQuantity) buyQuantity.value = quantity;
        };

        document.getElementById('quantity-minus')?.addEventListener('click', () => {
            quantity = Math.max(1, quantity - 1);
            render();
        });
        document.getElementById('quantity-plus')?.addEventListener('click', () => {
            quantity = Math.min(maxStock, quantity + 1);
            render();
        });
    })();
</script>
@endsection

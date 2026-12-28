@php
    $productPhoto = ltrim($product->foto ?? '', '/');
    if (!$productPhoto || $productPhoto === 'images/products/hijab-cokelat.png') {
        $productPhoto = 'images/products/eure-brown.jpg';
    }
    $isWished = in_array($product->id_produk, $wishlistedProductIds ?? [], false);
    $inStock = $product->relationLoaded('stokPlatform')
        ? ((int) $product->stokPlatform->sum('jumlah_stok') > 0)
        : true;
@endphp

<article
    class="product-card"
    data-product-id="{{ $product->id_produk }}"
    onclick="openQuickView({{ $product->id_produk }})"
>
    <div class="product-media">
        <img
            src="{{ asset($productPhoto) }}"
            alt="{{ $product->nama_produk }}"
            width="768"
            height="1152"
            loading="lazy"
            decoding="async"
        >

        @if(!$inStock)
            <span class="badge-soldout">Sold Out</span>
        @endif

        <button
            type="button"
            class="wish-card-btn {{ $isWished ? 'is-wished' : '' }}"
            data-wish-btn="{{ $product->id_produk }}"
            onclick="event.stopPropagation(); toggleWishlist({{ $product->id_produk }})"
            aria-label="{{ $isWished ? 'Hapus dari wishlist' : 'Simpan ke wishlist' }}"
            title="{{ $isWished ? 'Tersimpan di Wishlist' : 'Simpan ke Wishlist' }}"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="M12 20.2s-7.2-4.55-9-9.1C1.7 7.8 3.9 4.8 7.1 4.8c1.9 0 3.6 1 4.9 2.55 1.3-1.55 3-2.55 4.9-2.55 3.2 0 5.4 3 4.1 6.3-1.8 4.55-9 9.1-9 9.1Z"/>
            </svg>
        </button>

        @if($inStock)
            <button
                type="button"
                class="quick-add-btn"
                onclick="event.stopPropagation(); quickAdd({{ $product->id_produk }})"
                aria-label="Checkout {{ $product->nama_produk }}"
            >
                Checkout
            </button>
        @endif
    </div>

    <div class="product-meta">
        <div class="product-title">{{ $product->nama_produk }}</div>
        <div class="product-price">Rp {{ number_format($product->harga, 0, ',', '.') }},00</div>
    </div>
</article>

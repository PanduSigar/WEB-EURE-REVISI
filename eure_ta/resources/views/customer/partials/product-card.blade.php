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

<article class="product-card">
    <div class="product-media">
        <a href="/produk/{{ $product->id_produk }}" class="product-media-link" aria-label="Lihat detail {{ $product->nama_produk }}">
            <img
                src="{{ asset($productPhoto) }}"
                alt="{{ $product->nama_produk }}"
                width="768"
                height="1152"
                loading="lazy"
                decoding="async"
            >
        </a>

        @if(!$inStock)
            <span class="badge-soldout">Sold Out</span>
        @endif

        <form action="/wishlist/{{ $product->id_produk }}" method="POST" class="wish-card-form">
            @csrf
            <button
                type="submit"
                class="wish-card-btn {{ $isWished ? 'is-wished' : '' }}"
                aria-label="{{ $isWished ? 'Hapus ' . $product->nama_produk . ' dari wishlist' : 'Simpan ' . $product->nama_produk . ' ke wishlist' }}"
                title="{{ $isWished ? 'Tersimpan di Wishlist' : 'Simpan ke Wishlist' }}"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M12 20.2s-7.2-4.55-9-9.1C1.7 7.8 3.9 4.8 7.1 4.8c1.9 0 3.6 1 4.9 2.55 1.3-1.55 3-2.55 4.9-2.55 3.2 0 5.4 3 4.1 6.3-1.8 4.55-9 9.1-9 9.1Z"/>
                </svg>
            </button>
        </form>

        @if($inStock)
            <form action="/keranjang/{{ $product->id_produk }}" method="POST" class="quick-add-form">
                @csrf
                <button type="submit" class="quick-add-btn" aria-label="Tambahkan {{ $product->nama_produk }} ke keranjang">
                    + Keranjang
                </button>
            </form>
        @endif
    </div>

    <div class="product-meta">
        <a href="/produk/{{ $product->id_produk }}" class="product-title">{{ $product->nama_produk }}</a>
        <p class="product-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
    </div>
</article>

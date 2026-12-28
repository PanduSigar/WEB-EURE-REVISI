@extends('layouts.customer')

@section('title', 'Wishlist | EURE')

@section('content')
<section aria-labelledby="wishlistTitle">
    <div class="collection-header">
        <h1 class="section-title" id="wishlistTitle">wishlist</h1>

        <div class="collection-toolbar">
            <div class="toolbar-left">
                <span id="wishViewCount">{{ $items->count() }} {{ $items->count() === 1 ? 'Item' : 'Items' }}</span>
            </div>

            <div class="toolbar-right {{ $items->isEmpty() ? 'hidden' : '' }}" id="wishToolbarActions">
                <button type="button" class="toolbar-action muted" onclick="clearAllWishlist()">Clear All</button>
            </div>
        </div>
    </div>

    <div class="section" style="padding-top: 28px; padding-bottom: 72px;">
        <div class="product-grid {{ $items->isEmpty() ? 'hidden' : '' }}" id="wishlistGrid">
            @foreach($items as $item)
                @if($item->produk)
                    @include('customer.partials.product-card', ['product' => $item->produk])
                @endif
            @endforeach
        </div>

        <div id="wishlistEmpty" class="state-empty {{ $items->isNotEmpty() ? 'hidden' : '' }}">
            <h2>Your wishlist is empty</h2>
            <p>Simpan produk favorit Anda agar mudah ditemukan kembali saat ingin membeli.</p>
            <a href="/katalog?koleksi=new-arrival" class="btn-blush" style="max-width: 220px;">Shop Collection</a>
        </div>
    </div>
</section>

<script>
    (() => {
        const grid = document.getElementById('wishlistGrid');
        const empty = document.getElementById('wishlistEmpty');
        const actions = document.getElementById('wishToolbarActions');
        const countEl = document.getElementById('wishViewCount');

        const refreshWishlistViewState = () => {
            if (!grid) return;
            const remaining = grid.querySelectorAll('.product-card').length;
            if (countEl) countEl.textContent = `${remaining} ${remaining === 1 ? 'Item' : 'Items'}`;
            const isEmpty = remaining === 0;
            grid.classList.toggle('hidden', isEmpty);
            empty?.classList.toggle('hidden', !isEmpty);
            actions?.classList.toggle('hidden', isEmpty);
        };

        window.addEventListener('eure:wishlist-changed', (e) => {
            if (!e.detail || e.detail.wishlisted || !grid) return;
            const card = grid.querySelector(`.product-card[data-product-id="${e.detail.id}"]`);
            if (card) {
                card.remove();
                refreshWishlistViewState();
            }
        });

        window.clearAllWishlist = async () => {
            const { ok, data } = await window.EURE.jsonFetch('/wishlist', { method: 'DELETE' });
            if (!ok) {
                window.EURE.showToast('Gagal mengosongkan wishlist');
                return;
            }
            if (grid) grid.innerHTML = '';
            window.EURE.clearWishlistState();
            refreshWishlistViewState();
            window.EURE.showToast(data.message || 'Wishlist dikosongkan');
        };
    })();
</script>
@endsection

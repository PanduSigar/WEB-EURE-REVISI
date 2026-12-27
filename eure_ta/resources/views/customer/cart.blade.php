@extends('layouts.customer')

@section('title', 'Keranjang Belanja | EURE')

@section('content')
@php
    $cartSubtotal = $items->sum(fn ($item) => $item->produk->harga * $item->quantity);
    $cartCount = $items->sum('quantity');
    $freeShipThreshold = 300000;
    $shipPct = min(100, (int) round(($cartSubtotal / $freeShipThreshold) * 100));
    $shipRemaining = max(0, $freeShipThreshold - $cartSubtotal);
@endphp

<section aria-labelledby="cartTitle">
    <div class="collection-header" style="padding-bottom: 12px;">
        <nav aria-label="Breadcrumb" class="eure-breadcrumb">
            <a href="/">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="/katalog">Katalog</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Keranjang</span>
        </nav>
        <h1 class="section-title" id="cartTitle">shopping cart</h1>
    </div>

    <div class="section" style="padding-top: 16px; padding-bottom: 80px;">
        @if($items->isNotEmpty())
            <div class="shipping-meter" id="shippingMeter">
                <span id="shippingText">
                    @if($shipRemaining === 0)
                        Selamat! Pesanan Anda memenuhi syarat Gratis Ongkir Seluruh Indonesia.
                    @else
                        Tambah Rp {{ number_format($shipRemaining, 0, ',', '.') }} lagi untuk Gratis Ongkir (min. Rp 300.000).
                    @endif
                </span>
                <div class="shipping-bar">
                    <div class="shipping-fill" id="shippingFill" style="width: {{ $shipPct }}%;"></div>
                </div>
            </div>

            <div class="cart-page-grid">
                <div>
                    <div class="cart-toolbar">
                        <label class="cart-check-label" for="cart-select-all">
                            <input id="cart-select-all" type="checkbox" class="eure-checkbox" checked>
                            <span>Pilih Semua ({{ $items->count() }} produk)</span>
                        </label>

                        <button type="button" id="cart-remove-selected" class="cart-bulk-del">
                            <svg viewBox="0 0 24 24" fill="none" width="15" height="15" aria-hidden="true">
                                <path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3" stroke="currentColor" stroke-width="1.45" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Hapus Pilihan</span>
                        </button>
                    </div>

                    @foreach($items as $item)
                        @php
                            $productPhoto = ltrim($item->produk->foto ?? '', '/');
                            if (!$productPhoto || $productPhoto === 'images/products/hijab-cokelat.png') {
                                $productPhoto = 'images/products/eure-brown.jpg';
                            }
                            $lineTotal = $item->produk->harga * $item->quantity;
                        @endphp
                        <article
                            class="cart-card"
                            data-cart-card
                            data-id="{{ $item->id_keranjang }}"
                            data-unit-price="{{ $item->produk->harga }}"
                            data-qty="{{ $item->quantity }}"
                            data-line-total="{{ $lineTotal }}"
                        >
                            <div style="padding-top: 4px;">
                                <input
                                    type="checkbox"
                                    class="eure-checkbox cart-item-check"
                                    aria-label="Pilih {{ $item->produk->nama_produk }}"
                                    data-id="{{ $item->id_keranjang }}"
                                    checked
                                >
                            </div>

                            <a href="/produk/{{ $item->produk->id_produk }}" class="cart-card-thumb" aria-label="Lihat {{ $item->produk->nama_produk }}">
                                <img
                                    src="{{ asset($productPhoto) }}"
                                    alt="{{ $item->produk->nama_produk }}"
                                    width="82"
                                    height="109"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </a>

                            <div class="cart-card-body">
                                <div class="cart-card-top">
                                    <div>
                                        <a href="/produk/{{ $item->produk->id_produk }}" class="cart-card-name">{{ $item->produk->nama_produk }}</a>
                                        <p style="font-size: 11.5px; color: var(--muted); margin-top: 3px;">
                                            Rp {{ number_format($item->produk->harga, 0, ',', '.') }} / pcs
                                        </p>
                                    </div>
                                    <span class="cart-card-price">Rp {{ number_format($lineTotal, 0, ',', '.') }}</span>
                                </div>

                                <div class="cart-card-bottom">
                                    <form action="/keranjang" method="POST" class="cart-quantity-form" style="display:flex;align-items:center;gap:12px;" aria-label="Ubah jumlah {{ $item->produk->nama_produk }}">
                                        @csrf
                                        @method('PATCH')
                                        <div class="qty-stepper">
                                            <button type="button" data-quantity-step="-1" aria-label="Kurangi jumlah {{ $item->produk->nama_produk }}">&minus;</button>
                                            <input
                                                type="number"
                                                name="items[{{ $item->id_keranjang }}]"
                                                value="{{ $item->quantity }}"
                                                min="1"
                                                inputmode="numeric"
                                                aria-label="Jumlah {{ $item->produk->nama_produk }}"
                                                class="cart-quantity__input"
                                            >
                                            <button type="button" data-quantity-step="1" aria-label="Tambah jumlah {{ $item->produk->nama_produk }}">+</button>
                                        </div>
                                        <span style="font-size: 11px; color: var(--muted);">Tersimpan otomatis</span>
                                    </form>

                                    <form action="/keranjang/{{ $item->id_keranjang }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cart-remove-btn" onclick="return confirm('Hapus produk ini dari keranjang?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    <div style="margin-top: 18px;">
                        <a href="/katalog" class="section-sublink">&larr; Lanjutkan Belanja</a>
                    </div>
                </div>

                <aside class="cart-summary-card" aria-label="Ringkasan belanja">
                    <h2 class="cart-summary-title">Ringkasan Pesanan</h2>

                    <div class="detail-summary-row">
                        <span id="cart-subtotal-label">Subtotal ({{ $cartCount }} produk)</span>
                        <span id="cart-subtotal-value" style="color: var(--ink-deep); font-weight: 500; font-variant-numeric: tabular-nums;">Rp {{ number_format($cartSubtotal, 0, ',', '.') }}</span>
                    </div>

                    <div class="detail-summary-row total">
                        <span>Total Tagihan</span>
                        <span id="cart-total-value">Rp {{ number_format($cartSubtotal, 0, ',', '.') }}</span>
                    </div>
                    <p style="font-size: 11px; color: var(--muted); margin-bottom: 20px;">Belum termasuk ongkos kirim. Pembayaran tersedia melalui QRIS &amp; BCA.</p>

                    <a href="/checkout" class="btn-wine">Lanjut ke Checkout</a>

                    <div class="cart-pay-badges" aria-label="Metode pembayaran tersedia">
                        <span>100% Aman</span>
                        <span class="cart-pay-pill">QRIS</span>
                        <span class="cart-pay-pill">BCA</span>
                    </div>
                </aside>
            </div>
        @else
            <div class="state-empty">
                <h2>Your cart is empty</h2>
                <p>Temukan koleksi hijab dan aksesori favorit Anda untuk memulai pesanan.</p>
                <a href="/katalog?koleksi=new-arrival" class="btn-blush" style="max-width: 240px;">Shop Collection</a>
            </div>
        @endif
    </div>
</section>

<script>
    (() => {
        const rupiah = new Intl.NumberFormat('id-ID');
        const freeShipThreshold = 300000;
        const selectAll = document.getElementById('cart-select-all');
        const bulkDelete = document.getElementById('cart-remove-selected');
        const itemChecks = Array.from(document.querySelectorAll('.cart-item-check'));
        const subtotalLabel = document.getElementById('cart-subtotal-label');
        const subtotalValue = document.getElementById('cart-subtotal-value');
        const totalValue = document.getElementById('cart-total-value');
        const shippingText = document.getElementById('shippingText');
        const shippingFill = document.getElementById('shippingFill');
        const csrfToken = document.querySelector('input[name="_token"]')?.value || '';

        const refreshSummary = () => {
            if (!subtotalLabel || !subtotalValue || !totalValue) return;
            let total = 0;
            let qtySum = 0;
            let checkedCount = 0;

            itemChecks.forEach((check) => {
                if (!check.checked) return;
                checkedCount += 1;
                const card = check.closest('[data-cart-card]');
                if (!card) return;
                total += Number(card.dataset.lineTotal || 0);
                qtySum += Number(card.dataset.qty || 0);
            });

            subtotalLabel.textContent = `Subtotal (${qtySum} produk)`;
            subtotalValue.textContent = `Rp ${rupiah.format(total)}`;
            totalValue.textContent = `Rp ${rupiah.format(total)}`;

            if (shippingFill && shippingText) {
                const pct = Math.min(100, Math.round((total / freeShipThreshold) * 100));
                shippingFill.style.width = `${pct}%`;
                if (total >= freeShipThreshold) {
                    shippingText.textContent = 'Selamat! Pesanan Anda memenuhi syarat Gratis Ongkir Seluruh Indonesia.';
                } else {
                    const rem = freeShipThreshold - total;
                    shippingText.textContent = `Tambah Rp ${rupiah.format(rem)} lagi untuk Gratis Ongkir (min. Rp 300.000).`;
                }
            }

            if (selectAll) {
                selectAll.checked = itemChecks.length > 0 && checkedCount === itemChecks.length;
                selectAll.indeterminate = checkedCount > 0 && checkedCount < itemChecks.length;
            }
            if (bulkDelete) {
                bulkDelete.disabled = checkedCount === 0;
            }
        };

        selectAll?.addEventListener('change', () => {
            itemChecks.forEach((check) => {
                check.checked = selectAll.checked;
            });
            refreshSummary();
        });

        itemChecks.forEach((check) => check.addEventListener('change', refreshSummary));

        bulkDelete?.addEventListener('click', async () => {
            const selectedIds = itemChecks
                .filter((check) => check.checked)
                .map((check) => check.dataset.id)
                .filter(Boolean);

            if (!selectedIds.length) return;
            if (!window.confirm(`Hapus ${selectedIds.length} produk terpilih dari keranjang?`)) return;

            bulkDelete.disabled = true;
            try {
                for (const id of selectedIds) {
                    const body = new URLSearchParams({ _method: 'DELETE', _token: csrfToken });
                    await fetch(`/keranjang/${encodeURIComponent(id)}`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: body.toString(),
                        credentials: 'same-origin',
                    });
                }
                window.location.reload();
            } catch (error) {
                bulkDelete.disabled = false;
                window.alert('Gagal menghapus pilihan. Silakan coba lagi.');
            }
        });

        document.querySelectorAll('.cart-quantity-form').forEach((form) => {
            const quantity = form.querySelector('.cart-quantity__input');
            let submitTimer;

            const saveQuantity = () => {
                quantity.value = Math.max(1, Number.parseInt(quantity.value, 10) || 1);
                form.requestSubmit();
            };

            form.querySelectorAll('[data-quantity-step]').forEach((button) => {
                button.addEventListener('click', () => {
                    const step = Number(button.dataset.quantityStep);
                    quantity.value = Math.max(1, (Number.parseInt(quantity.value, 10) || 1) + step);
                    saveQuantity();
                });
            });

            quantity?.addEventListener('change', () => {
                window.clearTimeout(submitTimer);
                submitTimer = window.setTimeout(saveQuantity, 250);
            });
        });

        refreshSummary();
    })();
</script>
@endsection

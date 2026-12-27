@extends('layouts.customer')

@section('title', 'Checkout | EURE')

@section('content')
@php
    $user = auth('web')->user();
    $initialName = old('nama_penerima', $user->nama ?? '');
    $initialPhone = old('no_hp_penerima', $user->no_hp ?? '');
    $initialAddress = old('alamat_pengiriman', $user->alamat ?? '');
    $initialCourier = old('kurir', 'J&T Express');
    $initialShipping = $initialCourier === 'Kurir Lokal Lombok' ? 10000 : 35000;
    $initialTotal = $subtotal + $initialShipping;
    $totalQty = $items->sum('quantity');
@endphp

<div class="stack-shell">
    <a href="/keranjang" class="stack-back-link">
        <svg viewBox="0 0 20 20" fill="none" width="15" height="15" aria-hidden="true">
            <path d="M16 10H4m0 0 4-4m-4 4 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>Kembali ke Keranjang</span>
    </a>

    <header style="margin-bottom: 24px;">
        <h1 class="section-title">checkout</h1>
        <p style="font-size: 13px; color: var(--muted); margin-top: 6px;">Lengkapi detail pengiriman, kurir, dan metode pembayaran Anda.</p>
    </header>

    @if ($errors->any())
        <div class="auth-notice" role="alert" style="margin-bottom: 20px;">
            <ul style="list-style: disc; padding-left: 18px; margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/checkout" method="POST">
        @csrf

        <!-- 1. Alamat Pengiriman -->
        <section class="stack-card" aria-labelledby="checkout-address-title">
            <div class="stack-card-head">
                <h2 id="checkout-address-title">1. Alamat Pengiriman</h2>
            </div>

            <div class="profile-form-grid">
                <div class="field-group">
                    <label for="nama_penerima">Nama Penerima</label>
                    <input
                        id="nama_penerima"
                        type="text"
                        name="nama_penerima"
                        value="{{ $initialName }}"
                        autocomplete="name"
                        placeholder="Nama lengkap penerima"
                        required
                    >
                </div>

                <div class="field-group">
                    <label for="no_hp_penerima">Nomor WhatsApp / HP</label>
                    <input
                        id="no_hp_penerima"
                        type="tel"
                        name="no_hp_penerima"
                        value="{{ $initialPhone }}"
                        autocomplete="tel"
                        placeholder="Contoh: +62812xxxxxxxx"
                        required
                    >
                </div>
            </div>

            <div class="field-group" style="margin-bottom: 0;">
                <label for="alamat_pengiriman">Alamat Lengkap</label>
                <textarea
                    id="alamat_pengiriman"
                    name="alamat_pengiriman"
                    autocomplete="street-address"
                    rows="3"
                    placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan, kota, kode pos"
                    required
                >{{ $initialAddress }}</textarea>
            </div>
        </section>

        <!-- 2. Rincian Pesanan -->
        <section class="stack-card" aria-labelledby="checkout-items-title">
            <div class="stack-card-head">
                <h2 id="checkout-items-title">2. Rincian Pesanan ({{ $totalQty }} Produk)</h2>
            </div>

            <div style="display: flex; flex-direction: column; gap: 14px;">
                @foreach($items as $item)
                    @php
                        $itemPhoto = ltrim($item->produk->foto ?? '', '/');
                        if (!$itemPhoto || $itemPhoto === 'images/products/hijab-cokelat.png') {
                            $itemPhoto = 'images/products/eure-brown.jpg';
                        }
                        $lineTotal = $item->produk->harga * $item->quantity;
                    @endphp
                    <div class="order-item-row">
                        <div class="order-item-thumb">
                            <img
                                src="{{ asset($itemPhoto) }}"
                                alt="{{ $item->produk->nama_produk }}"
                                width="68"
                                height="78"
                            >
                        </div>
                        <div class="order-item-info">
                            <div class="order-item-name">{{ $item->produk->nama_produk }}</div>
                            <div class="order-item-meta">{{ $item->quantity }} &times; Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</div>
                        </div>
                        <div class="order-item-subtotal">Rp {{ number_format($lineTotal, 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- 3. Kurir Pengiriman -->
        <section class="stack-card" aria-labelledby="checkout-shipping-title">
            <div class="stack-card-head">
                <h2 id="checkout-shipping-title">3. Kurir Pengiriman</h2>
            </div>

            <div class="pay-options">
                <label class="pay-option-label">
                    <input type="radio" name="kurir" value="J&T Express" @checked($initialCourier === 'J&T Express')>
                    <span>
                        <strong>J&amp;T Express (Reguler)</strong>
                        <small>Estimasi 2-4 hari kerja</small>
                    </span>
                    <span class="pay-option-price">Rp 35.000</span>
                </label>

                <label class="pay-option-label">
                    <input type="radio" name="kurir" value="Kurir Lokal Lombok" @checked($initialCourier === 'Kurir Lokal Lombok')>
                    <span>
                        <strong>Kurir Lokal Lombok</strong>
                        <small>Estimasi 1-2 hari kerja</small>
                    </span>
                    <span class="pay-option-price">Rp 10.000</span>
                </label>
            </div>
        </section>

        <!-- 4. Metode Pembayaran -->
        <section class="stack-card" aria-labelledby="checkout-payment-title">
            <div class="stack-card-head">
                <h2 id="checkout-payment-title">4. Metode Pembayaran</h2>
            </div>

            <div class="pay-options">
                <label class="pay-option-label">
                    <input type="radio" name="metode_pembayaran" value="QRIS Instant" @checked(old('metode_pembayaran', 'QRIS Instant') === 'QRIS Instant')>
                    <span>
                        <strong>QRIS Instant</strong>
                        <small>Mendukung seluruh bank &amp; e-wallet (BCA, Mandiri, GoPay, OVO, ShopeePay)</small>
                    </span>
                </label>

                <label class="pay-option-label">
                    <input type="radio" name="metode_pembayaran" value="Transfer Virtual Account BCA" @checked(old('metode_pembayaran') === 'Transfer Virtual Account BCA')>
                    <span>
                        <strong>Transfer Bank BCA</strong>
                        <small>Virtual Account otomatis 24 jam melalui myBCA, BCA mobile, atau ATM BCA</small>
                    </span>
                </label>
            </div>
        </section>

        <!-- 5. Ringkasan Pembayaran -->
        <section class="stack-card" aria-labelledby="checkout-summary-title">
            <div class="stack-card-head">
                <h2 id="checkout-summary-title">5. Ringkasan Pembayaran</h2>
            </div>

            <div class="detail-summary-row">
                <span>Subtotal Produk</span>
                <span style="font-variant-numeric: tabular-nums;">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="detail-summary-row">
                <span id="shipping-label">Biaya Pengiriman ({{ $initialCourier }})</span>
                <span id="shipping-cost" style="font-variant-numeric: tabular-nums;">Rp {{ number_format($initialShipping, 0, ',', '.') }}</span>
            </div>
            <div class="detail-summary-row total" style="margin-bottom: 20px;">
                <span>Total Tagihan</span>
                <span id="checkout-total" data-subtotal="{{ $subtotal }}">Rp {{ number_format($initialTotal, 0, ',', '.') }}</span>
            </div>

            <button type="submit" class="btn-wine">
                <span id="pay-button-label">Bayar Sekarang: Rp {{ number_format($initialTotal, 0, ',', '.') }}</span>
            </button>
        </section>
    </form>
</div>

<script>
    (() => {
        const checkoutTotal = document.getElementById('checkout-total');
        const shippingCost = document.getElementById('shipping-cost');
        const shippingLabel = document.getElementById('shipping-label');
        const payButtonLabel = document.getElementById('pay-button-label');
        const subtotal = Number(checkoutTotal?.dataset.subtotal ?? 0);
        const rupiah = new Intl.NumberFormat('id-ID');

        document.querySelectorAll('input[name="kurir"]').forEach((input) => {
            input.addEventListener('change', () => {
                const shipping = input.value === 'Kurir Lokal Lombok' ? 10000 : 35000;
                const total = subtotal + shipping;
                if (shippingLabel) shippingLabel.textContent = `Biaya Pengiriman (${input.value})`;
                if (shippingCost) shippingCost.textContent = `Rp ${rupiah.format(shipping)}`;
                if (checkoutTotal) checkoutTotal.textContent = `Rp ${rupiah.format(total)}`;
                if (payButtonLabel) payButtonLabel.textContent = `Bayar Sekarang: Rp ${rupiah.format(total)}`;
            });
        });
    })();
</script>
@endsection

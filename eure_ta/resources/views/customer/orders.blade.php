@extends('layouts.customer')

@section('title', 'Riwayat Pesanan | EURE')

@section('content')
@php
    $customer = Auth::guard('web')->user();
    $statusTabs = [
        'semua' => 'Semua',
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];
    $statusLabels = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];
    $statusBadgeClasses = [
        'menunggu_pembayaran' => 'status-unpaid',
        'diproses' => 'status-processing',
        'dikirim' => 'status-shipped',
        'selesai' => 'status-completed',
        'dibatalkan' => 'status-cancelled',
    ];
@endphp

<section aria-labelledby="ordersPageTitle">
    <div class="collection-header" style="padding-bottom: 10px;">
        <h1 class="section-title" id="ordersPageTitle">profile</h1>
    </div>

    <div class="profile-layout">
        @include('customer.partials.profile-sidebar', [
            'customer' => $customer,
            'activeTab' => 'orders',
            'orderCount' => $orders->count(),
        ])

        <div class="profile-panel">
            <h2 class="profile-panel-title">Riwayat Pesanan Saya</h2>
            <p class="profile-panel-sub">Pantau perkembangan pesanan dan proses pengiriman Anda</p>

            <div class="order-tabs" role="tablist" aria-label="Filter status pesanan">
                @foreach($statusTabs as $statusKey => $statusLabel)
                    <button
                        type="button"
                        class="order-tab {{ $statusKey === 'semua' ? 'active' : '' }}"
                        data-order-filter="{{ $statusKey }}"
                        role="tab"
                        aria-selected="{{ $statusKey === 'semua' ? 'true' : 'false' }}"
                    >
                        {{ $statusLabel }}
                    </button>
                @endforeach
            </div>

            <div id="ordersList">
                @forelse($orders as $order)
                    @php
                        $status = $order->status_pesanan;
                        $statusLabel = $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status));
                        $badgeClass = $statusBadgeClasses[$status] ?? 'status-processing';
                    @endphp
                    <article class="order-card" data-order-status="{{ $status }}">
                        <header class="order-card-head">
                            <div class="order-head-meta">
                                <time datetime="{{ $order->created_at?->toISOString() }}">
                                    {{ $order->created_at?->locale('id')->translatedFormat('d F Y') }}
                                </time>
                                <span aria-hidden="true">&bull;</span>
                                <span>ID Pesanan <span class="order-code">{{ $order->kode_pesanan }}</span></span>
                            </div>
                            <span class="order-status-badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                        </header>

                        <div class="order-items-list">
                            @foreach($order->detailPesanan as $detail)
                                @php
                                    $productPhoto = ltrim($detail->produk->foto ?? '', '/');
                                    if (!$productPhoto || $productPhoto === 'images/products/hijab-cokelat.png') {
                                        $productPhoto = 'images/products/eure-brown.jpg';
                                    }
                                    $quantity = max(1, (int) $detail->jumlah);
                                    $lineTotal = (int) $detail->harga_satuan * $quantity;
                                @endphp
                                <a href="/produk/{{ $detail->produk->id_produk }}" class="order-item-row">
                                    <div class="order-item-thumb">
                                        <img
                                            src="{{ asset($productPhoto) }}"
                                            alt="{{ $detail->produk->nama_produk }}"
                                            width="68"
                                            height="78"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    </div>
                                    <div class="order-item-info">
                                        <div class="order-item-name">{{ $detail->produk->nama_produk }}</div>
                                        <div class="order-item-meta">{{ $quantity }} &times; Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</div>
                                    </div>
                                    <div class="order-item-subtotal">Rp {{ number_format($lineTotal, 0, ',', '.') }}</div>
                                </a>
                            @endforeach
                        </div>

                        <footer class="order-card-foot">
                            <div class="order-courier">
                                @if($order->kurir)
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path d="M3 7h11v10H3V7Zm11 4h4l3 3v3h-7v-6Z" stroke-linejoin="round"/>
                                        <circle cx="7" cy="18" r="1.5"/>
                                        <circle cx="18" cy="18" r="1.5"/>
                                    </svg>
                                    <span><strong>{{ $order->kurir }}</strong>@if($order->no_resi) &middot; Resi: {{ $order->no_resi }}@endif</span>
                                @endif
                            </div>

                            <div class="order-foot-right">
                                <div class="order-total-stack">
                                    <span class="order-total-label">Total Belanja</span>
                                    <span class="order-total-val">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                </div>

                                <div class="order-actions">
                                    <a href="/pesanan-saya/{{ rawurlencode($order->kode_pesanan) }}" class="btn-order-outline">
                                        Lihat Rincian
                                    </a>

                                    @if($status === 'menunggu_pembayaran')
                                        <a href="/pembayaran/{{ rawurlencode($order->kode_pesanan) }}" class="btn-order-primary">
                                            Bayar Sekarang
                                        </a>
                                    @endif

                                    @if($status === 'dikirim')
                                        <form action="/pesanan-saya/{{ rawurlencode($order->kode_pesanan) }}/terima" method="POST">
                                            @csrf
                                            <button type="submit" class="btn-order-primary" onclick="return confirm('Pastikan pesanan sudah Anda terima?')">
                                                Terima Pesanan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </footer>
                    </article>
                @empty
                    <div class="state-empty">
                        <h2>Belum ada pesanan</h2>
                        <p>Riwayat pesanan Anda akan tampil di sini setelah Anda menyelesaikan checkout.</p>
                        <a href="/katalog?koleksi=new-arrival" class="btn-blush" style="max-width: 240px;">Mulai Belanja</a>
                    </div>
                @endforelse
            </div>

            <div class="state-empty hidden" id="ordersNoResults">
                <h2>Belum ada pesanan</h2>
                <p>Tidak ada pesanan pada status ini.</p>
            </div>
        </div>
    </div>
</section>

<script>
    (() => {
        const orderTabs = document.querySelectorAll('[data-order-filter]');
        const orderCards = document.querySelectorAll('[data-order-status]');
        const ordersNoResults = document.getElementById('ordersNoResults');

        orderTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const filter = tab.dataset.orderFilter;
                let visibleCount = 0;

                orderTabs.forEach((item) => {
                    const active = item === tab;
                    item.classList.toggle('active', active);
                    item.setAttribute('aria-selected', active ? 'true' : 'false');
                });

                orderCards.forEach((card) => {
                    const visible = filter === 'semua' || card.dataset.orderStatus === filter;
                    card.classList.toggle('hidden', !visible);
                    if (visible) visibleCount += 1;
                });

                if (ordersNoResults) {
                    ordersNoResults.classList.toggle('hidden', visibleCount !== 0 || orderCards.length === 0);
                }
            });
        });
    })();
</script>
@endsection

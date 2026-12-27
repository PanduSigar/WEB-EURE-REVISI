@extends('layouts.admin')

@section('content')
@php
    $statusLabels = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];
@endphp

<style>
    .orders-wrap {
        max-width: 1380px;
        margin: 0 auto;
        padding-bottom: 50px;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
        color: var(--eure-ink);
    }

    .orders-header {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 24px 28px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.03);
        margin-bottom: 20px;
    }

    .orders-header h1 {
        font-size: clamp(20px, 2.2vw, 24px);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--eure-ink);
        margin: 0 0 6px;
        line-height: 1.25;
    }

    .orders-header p.orders-subtitle {
        font-size: 14px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin: 0;
        line-height: 1.5;
    }

    .orders-header__actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .orders-btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        color: var(--eure-ink);
        padding: 9.5px 15px;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .orders-btn-outline:hover {
        background: var(--eure-canvas);
        border-color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        color: var(--eure-ink);
    }

    /* 5 Kartu Status Pesanan (Gaya Kartu Stok dengan Ikon Kotak di Kanan) */
    .orders-kpi-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    @media (max-width: 1180px) {
        .orders-kpi-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .orders-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .orders-status-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 18px 20px;
        cursor: pointer;
        text-align: left;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 1px 2px rgba(30, 41, 59, 0.03);
        transition: all 0.18s ease;
    }

    .orders-status-card:hover {
        transform: translateY(-2px);
        border-color: rgba(30, 41, 59, 0.12);
        box-shadow: 0 8px 18px -6px rgba(30, 41, 59, 0.08);
    }

    /* State Kartu Aktif (Soft Blue Outline selaras dengan tombol filter) */
    .orders-status-card.is-active {
        background: var(--eure-canvas);
        border-color: var(--eure-channel-web);
        box-shadow: 0 0 0 2px rgba(30, 41, 59, 0.12);
    }

    .orders-status-card__label {
        font-size: 12.5px;
        font-weight: 600;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-bottom: 8px;
    }

    .orders-status-card__metric {
        display: flex;
        align-items: baseline;
        gap: 6px;
        margin-bottom: 6px;
    }

    .orders-status-card__count {
        font-size: 26px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.025em;
        font-variant-numeric: tabular-nums;
    }

    .orders-status-card__unit {
        font-size: 12.5px;
        font-weight: 500;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .orders-status-card__sub {
        font-size: 11.5px;
        font-weight: 500;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        line-height: 1.3;
    }

    .orders-status-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Main Table Card */
    .orders-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.03);
        overflow: hidden;
    }

    .orders-toolbar {
        padding: 18px 24px;
        border-bottom: 1px solid var(--eure-canvas);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .orders-platform-pills {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .orders-pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 15px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--eure-ink);
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .orders-pill-btn:hover {
        background: var(--eure-canvas);
        color: var(--eure-ink);
    }

    .orders-pill-btn.is-active {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-channel-web);
        border-color: var(--eure-channel-web);
        box-shadow: 0 0 0 2px rgba(30, 41, 59, 0.12);
    }

    .orders-search-wrap {
        position: relative;
        min-width: 260px;
    }

    .orders-search-wrap svg {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .orders-search-wrap input {
        width: 100%;
        padding: 8px 14px 8px 34px;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 10px;
        font-size: 12.5px;
        color: var(--eure-ink);
        outline: none;
        transition: all 0.15s ease;
    }

    .orders-search-wrap input:focus {
        border-color: var(--eure-channel-web);
        background: var(--eure-surface);
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.08);
    }

    .orders-table-scroll {
        overflow-x: auto;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .orders-table th {
        padding: 13px 18px;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        background: var(--eure-canvas);
        border-bottom: 1px solid rgba(30, 41, 59, 0.12);
        white-space: nowrap;
    }

    .orders-table td {
        padding: 16px 18px;
        font-size: 13px;
        color: var(--eure-ink);
        border-bottom: 1px solid var(--eure-canvas);
        vertical-align: middle;
    }

    

    .orders-table tr:last-child td {
        border-bottom: 0;
    }

    .orders-table tr:hover td {
        background: var(--eure-canvas);
    }

    .order-code {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--eure-ink);
    }

    .order-time {
        font-size: 11.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-top: 2px;
    }

    .badge-channel {
        display: inline-flex;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .badge-channel--website { background: color-mix(in srgb, var(--eure-channel-web) 10%, var(--eure-surface)); color: var(--eure-ink); border: 1px solid color-mix(in srgb, var(--eure-channel-web) 28%, var(--eure-surface)); }
    .badge-channel--shopee { background: color-mix(in srgb, var(--eure-channel-shopee) 10%, var(--eure-surface)); color: var(--eure-ink); border: 1px solid color-mix(in srgb, var(--eure-channel-shopee) 28%, var(--eure-surface)); }
    .badge-channel--whatsapp { background: color-mix(in srgb, var(--eure-channel-wa) 10%, var(--eure-surface)); color: var(--eure-ink); border: 1px solid color-mix(in srgb, var(--eure-channel-wa) 28%, var(--eure-surface)); }

    .customer-name {
        font-weight: 600;
        color: var(--eure-ink);
    }

    .customer-phone {
        font-size: 11.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-top: 2px;
    }

    .order-items-list {
        font-size: 12.5px;
        color: var(--eure-ink);
        max-width: 240px;
    }

    .order-payment-pill {
        display: inline-flex;
        align-items: center;
        margin-top: 4px;
        padding: 2px 8px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-channel-web);
        border: 1px solid color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
    }

    .order-total {
        font-weight: 700;
        color: var(--eure-ink);
        white-space: nowrap;
    }

    .status-select {
        appearance: none;
        padding: 6px 26px 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid rgba(30, 41, 59, 0.12);
        cursor: pointer;
        outline: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='rgba(30,41,59,0.72)' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 9px center;
    }

    .status-select--menunggu_pembayaran { background-color: color-mix(in srgb, var(--eure-channel-shopee) 10%, var(--eure-surface)); color: var(--eure-ink); border-color: color-mix(in srgb, var(--eure-channel-shopee) 28%, var(--eure-surface)); }
    .status-select--diproses { background-color: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); color: var(--eure-channel-web); border-color: color-mix(in srgb, var(--eure-channel-web) 28%, var(--eure-surface)); }
    .status-select--dikirim { background-color: color-mix(in srgb, var(--eure-channel-wa) 10%, var(--eure-surface)); color: var(--eure-channel-wa); border-color: color-mix(in srgb, var(--eure-channel-wa) 28%, var(--eure-surface)); }
    .status-select--selesai { background-color: color-mix(in srgb, var(--eure-channel-wa) 10%, var(--eure-surface)); color: var(--eure-channel-wa); border-color: color-mix(in srgb, var(--eure-channel-wa) 28%, var(--eure-surface)); }
    .status-select--dibatalkan { background-color: color-mix(in srgb, var(--eure-status-critical) 10%, var(--eure-surface)); color: var(--eure-status-critical); border-color: color-mix(in srgb, var(--eure-status-critical) 28%, var(--eure-surface)); }

    .resi-form {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .resi-input {
        width: 150px;
        height: 38px;
        padding: 8px 12px;
        box-sizing: border-box;
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 10px;
        font-size: 12px;
        color: var(--eure-ink);
        background: var(--eure-surface);
        outline: none;
        transition: all 0.15s ease;
    }

    .resi-input:focus {
        border-color: var(--eure-channel-web);
        background: var(--eure-surface);
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.08);
    }

    .resi-save-btn {
        padding: 7px 13px;
        border-radius: 9px;
        border: 1px solid rgba(30, 41, 59, 0.12);
        background: var(--eure-surface);
        color: var(--eure-ink);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }

    .resi-save-btn:hover {
        background: var(--eure-ink);
        border-color: var(--eure-ink);
        color: var(--eure-surface);
    }
</style>

<div class="orders-wrap">
    <header class="orders-header">
        <div>
            <h1>Kelola Pesanan Website</h1>
            <p class="orders-subtitle">Pantau, verifikasi status, dan perbarui nomor resi pengiriman dari seluruh saluran.</p>
        </div>
        <div class="orders-header__actions">
            <a href="/admin/export/transaksi" class="orders-btn-outline">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                <span>Ekspor CSV</span>
            </a>
        </div>
    </header>

    <!-- 5 Interactive Status Filter Cards (Gaya Kartu Stok dengan Ikon Kotak) -->
    <section class="orders-kpi-grid" aria-label="Filter status pesanan">
        {{-- 1. Semua Pesanan --}}
        <button type="button" class="orders-status-card is-active" data-status-filter="all">
            <div>
                <div class="orders-status-card__label">Semua Pesanan</div>
                <div class="orders-status-card__metric">
                    <span class="orders-status-card__count" style="color: var(--eure-ink);">{{ $statusCounts['all'] }}</span>
                    <span class="orders-status-card__unit">order</span>
                </div>
                <div class="orders-status-card__sub">Gabungan 3 saluran</div>
            </div>
            <span class="orders-status-icon" style="background: var(--eure-canvas); color: var(--eure-ink);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
            </span>
        </button>

        {{-- 2. Menunggu Bayar --}}
        <button type="button" class="orders-status-card" data-status-filter="menunggu_pembayaran">
            <div>
                <div class="orders-status-card__label">Menunggu Bayar</div>
                <div class="orders-status-card__metric">
                    <span class="orders-status-card__count" style="color: var(--eure-channel-shopee);">{{ $statusCounts['menunggu_pembayaran'] }}</span>
                    <span class="orders-status-card__unit">order</span>
                </div>
                <div class="orders-status-card__sub">Belum terverifikasi</div>
            </div>
            <span class="orders-status-icon" style="background: color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface)); color: var(--eure-channel-shopee);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </span>
        </button>

        {{-- 3. Diproses --}}
        <button type="button" class="orders-status-card" data-status-filter="diproses">
            <div>
                <div class="orders-status-card__label">Diproses</div>
                <div class="orders-status-card__metric">
                    <span class="orders-status-card__count" style="color: var(--eure-channel-web);">{{ $statusCounts['diproses'] }}</span>
                    <span class="orders-status-card__unit">order</span>
                </div>
                <div class="orders-status-card__sub">Sedang dikemas</div>
            </div>
            <span class="orders-status-icon" style="background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); color: var(--eure-channel-web);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                </svg>
            </span>
        </button>

        {{-- 4. Dikirim --}}
        <button type="button" class="orders-status-card" data-status-filter="dikirim">
            <div>
                <div class="orders-status-card__label">Dikirim</div>
                <div class="orders-status-card__metric">
                    <span class="orders-status-card__count" style="color: var(--eure-channel-wa);">{{ $statusCounts['dikirim'] }}</span>
                    <span class="orders-status-card__unit">order</span>
                </div>
                <div class="orders-status-card__sub">Dalam perjalanan</div>
            </div>
            <span class="orders-status-icon" style="background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface)); color: var(--eure-channel-wa);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="3" width="15" height="13"></rect>
                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                </svg>
            </span>
        </button>

        {{-- 5. Selesai --}}
        <button type="button" class="orders-status-card" data-status-filter="selesai">
            <div>
                <div class="orders-status-card__label">Selesai</div>
                <div class="orders-status-card__metric">
                    <span class="orders-status-card__count" style="color: var(--eure-channel-wa);">{{ $statusCounts['selesai'] }}</span>
                    <span class="orders-status-card__unit">order</span>
                </div>
                <div class="orders-status-card__sub">Berhasil diterima</div>
            </div>
            <span class="orders-status-icon" style="background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface)); color: var(--eure-channel-wa);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </span>
        </button>
    </section>

    <section class="orders-card">
        <div class="orders-toolbar">
            <div class="orders-platform-pills" role="tablist">
                <button type="button" class="orders-pill-btn is-active" data-platform-filter="all">
                    Semua Saluran
                </button>
                @foreach($platforms as $platform)
                    <button type="button" class="orders-pill-btn" data-platform-filter="{{ strtolower($platform->nama_platform) }}">
                        {{ $platform->nama_platform === 'Website' ? 'Web' : $platform->nama_platform }}
                    </button>
                @endforeach
            </div>

            <div class="orders-search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="search" id="adminOrdersSearch" placeholder="Cari kode, pelanggan, atau resi..." autocomplete="off">
            </div>
        </div>

        <div class="orders-table-scroll">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Pesanan &amp; Waktu</th>
                        <th>Saluran</th>
                        <th>Pelanggan</th>
                        <th>Produk &amp; Pembayaran</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>No. Resi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @php
                            $platName = $order->platform?->nama_platform ?? 'Website';
                            $platSlug = strtolower(trim($platName));
                            $statusSlug = strtolower(trim($order->status_pesanan));
                            $customerName = $order->pelanggan?->nama ?? $order->nama_penerima ?? '-';
                            $productSummary = $order->detailPesanan->map(fn ($d) => $d->jumlah . '× ' . ($d->produk?->nama_produk ?? 'Produk'))->implode(', ');
                            $paymentMethod = $order->pembayaran?->metode_pembayaran ?? 'Belum ditentukan';
                            $searchBlob = strtolower(implode(' ', [
                                $order->kode_pesanan,
                                $customerName,
                                $platName,
                                $productSummary,
                                $order->no_resi ?? '',
                            ]));
                        @endphp
                        <tr class="order-manage-row"
                            data-status="{{ $statusSlug }}"
                            data-platform="{{ $platSlug }}"
                            data-search="{{ $searchBlob }}">
                            <td>
                                <div class="order-code">{{ $order->kode_pesanan }}</div>
                                <div class="order-time">
                                    {{ $order->created_at ? $order->created_at->locale('id')->translatedFormat('d M Y · H:i') : $order->tanggal }}
                                </div>
                            </td>
                            <td>
                                <span class="badge-channel badge-channel--{{ $platSlug }}">
                                    {{ $platSlug === 'website' ? 'Web' : $platName }}
                                </span>
                            </td>
                            <td>
                                <div class="customer-name">{{ $customerName }}</div>
                                @if($order->no_hp_penerima)
                                    <div class="customer-phone">{{ $order->no_hp_penerima }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="order-items-list">{{ $productSummary ?: '—' }}</div>
                                <span class="order-payment-pill">{{ $paymentMethod }}</span>
                            </td>
                            <td class="order-total">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </td>
                            <td>
                                <form action="/admin/pesanan/{{ $order->id_pesanan }}/status" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select
                                        name="status_pesanan"
                                        class="status-select status-select--{{ $statusSlug }}"
                                        onchange="this.form.submit()"
                                        aria-label="Ubah status pesanan {{ $order->kode_pesanan }}"
                                    >
                                        @foreach($statusLabels as $value => $label)
                                            <option value="{{ $value }}" {{ $order->status_pesanan == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>
                                <form action="/admin/pesanan/{{ $order->id_pesanan }}/resi" method="POST" class="resi-form">
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="text"
                                        name="no_resi"
                                        value="{{ $order->no_resi ?? '' }}"
                                        placeholder="Input no. resi..."
                                        class="resi-input"
                                    >
                                    <button type="submit" class="resi-save-btn">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 36px; color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                                Belum ada pesanan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                    <tr id="ordersEmptyRow" style="display: none;">
                        <td colspan="7" style="text-align: center; padding: 36px; color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                            Tidak ada pesanan yang cocok dengan filter atau pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('adminOrdersSearch');
        const statusCards = document.querySelectorAll('[data-status-filter]');
        const platformBtns = document.querySelectorAll('[data-platform-filter]');
        const rows = document.querySelectorAll('.order-manage-row');
        const emptyRow = document.getElementById('ordersEmptyRow');

        let activeStatus = 'all';
        let activePlatform = 'all';

        function applyOrderFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            rows.forEach(row => {
                const matchStatus = activeStatus === 'all' || row.getAttribute('data-status') === activeStatus;
                const matchPlatform = activePlatform === 'all' || row.getAttribute('data-platform') === activePlatform;
                const matchSearch = !q || (row.getAttribute('data-search') || '').includes(q);

                if (matchStatus && matchPlatform && matchSearch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (emptyRow) {
                emptyRow.style.display = (visibleCount === 0 && rows.length > 0) ? '' : 'none';
            }
        }

        statusCards.forEach(card => {
            card.addEventListener('click', function () {
                statusCards.forEach(c => c.classList.remove('is-active'));
                this.classList.add('is-active');
                activeStatus = this.getAttribute('data-status-filter');
                applyOrderFilters();
            });
        });

        platformBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                platformBtns.forEach(b => b.classList.remove('is-active'));
                this.classList.add('is-active');
                activePlatform = this.getAttribute('data-platform-filter');
                applyOrderFilters();
            });
        });

        searchInput?.addEventListener('input', applyOrderFilters);
    });
</script>
@endsection

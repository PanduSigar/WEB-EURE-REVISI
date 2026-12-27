@extends('layouts.admin')

@section('content')
@php
    $allPlatforms = $platforms ?? \App\Models\Platform::orderBy('id_platform', 'asc')->get();

    // Filter saluran non-website (WhatsApp, Shopee, dll.); jika kosong tampilkan semua
    $channelPlatforms = $allPlatforms->filter(function ($p) {
        return !str_contains(strtolower($p->nama_platform), 'web');
    })->values();

    if ($channelPlatforms->isEmpty()) {
        $channelPlatforms = $allPlatforms;
    }

    $allProducts = $products ?? \App\Models\Produk::with('stokPlatform')->orderBy('nama_produk', 'asc')->get();

    // Siapkan peta stok per produk & platform untuk JavaScript
    $stockMatrix = [];
    foreach ($allProducts as $prd) {
        $stockMatrix[$prd->id_produk] = [];
        foreach ($channelPlatforms as $plt) {
            $row = $prd->stokPlatform->firstWhere('id_platform', $plt->id_platform);
            $stockMatrix[$prd->id_produk][$plt->id_platform] = (int) ($row->jumlah_stok ?? 0);
        }
    }

    $defaultPlatform = $channelPlatforms->first();
@endphp

<style>
    .eure-wrap {
        max-width: 1320px;
        margin: 0 auto;
        padding-bottom: 48px;
        color: var(--eure-ink);
    }
    .eure-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 1px 2px rgba(30, 41, 59, 0.03);
    }

    /* Alerts */
    .eure-alert-success {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        border: 1px solid color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        color: var(--eure-channel-wa);
        padding: 14px 18px;
        border-radius: 14px;
        margin-bottom: 20px;
        font-size: 13.5px;
        font-weight: 600;
    }
    .eure-alert-error {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--eure-channel-shopee);
        border: 1px solid var(--eure-channel-shopee);
        color: var(--eure-channel-shopee);
        padding: 14px 18px;
        border-radius: 14px;
        margin-bottom: 20px;
        font-size: 13.5px;
        font-weight: 600;
    }

    /* Header Banner */
    .eure-header {
        padding: 24px 28px;
        margin-bottom: 24px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }
    .eure-header h1 {
        font-size: 24px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0;
    }
    .eure-header p {
        font-size: 14px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin: 6px 0 0;
    }

    /* 2-Column Main Grid */
    .eure-pos-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 22px;
        align-items: start;
    }
    @media (min-width: 1024px) {
        .eure-pos-grid {
            grid-template-columns: 1fr 1.15fr;
        }
    }
    .eure-col-stack {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* Card Section Header */
    .eure-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .eure-card-title {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 15.5px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0;
    }
    .eure-req {
        color: var(--eure-channel-shopee);
    }
    .eure-card-hint {
        font-size: 12px;
        font-weight: 500;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    /* Platform Selector Cards (WhatsApp Hijau & Shopee Oren) */
    .eure-plat-choices {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    .eure-plat-option {
        border: 1.5px solid rgba(30, 41, 59, 0.12);
        border-radius: 14px;
        padding: 20px 16px;
        background: var(--eure-surface);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .eure-plat-option:hover {
        border-color: rgba(30, 41, 59, 0.12);
        background: var(--eure-canvas);
    }
    .eure-plat-option.active-green {
        border-color: var(--eure-channel-wa);
        background: color-mix(in srgb, var(--eure-channel-wa) 10%, var(--eure-surface));
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.12);
    }
    .eure-plat-option.active-orange {
        border-color: var(--eure-channel-shopee);
        background: color-mix(in srgb, var(--eure-channel-shopee) 10%, var(--eure-surface));
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.12);
    }
    .eure-plat-option.active-blue {
        border-color: var(--eure-channel-web);
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.12);
    }
    .eure-plat-badge-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
    }
    .eure-plat-opt-name {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--eure-ink);
    }
    .eure-plat-opt-sub {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-top: 3px;
    }

    /* Form Controls */
    .eure-form-grid-2 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 14px;
    }
    @media (min-width: 640px) {
        .eure-form-grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    .eure-label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--eure-ink);
        margin-bottom: 7px;
    }
    .eure-input, .eure-select {
        width: 100%;
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 11px;
        padding: 10.5px 14px;
        font-size: 13.5px;
        color: var(--eure-ink);
        background: var(--eure-surface);
        transition: all 0.16s ease;
    }
    .eure-input:focus, .eure-select:focus {
        outline: none;
        border-color: var(--eure-channel-web);
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.1);
    }
    .eure-phone-group {
        display: flex;
        align-items: stretch;
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 11px;
        overflow: hidden;
        background: var(--eure-surface);
        transition: all 0.16s ease;
    }
    .eure-phone-group:focus-within {
        border-color: var(--eure-channel-web);
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.1);
    }
    .eure-phone-prefix {
        display: flex;
        align-items: center;
        padding: 0 12px;
        background: var(--eure-canvas);
        border-right: 1px solid rgba(30, 41, 59, 0.12);
        font-size: 13px;
        font-weight: 600;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }
    .eure-phone-input {
        flex: 1;
        border: none;
        padding: 10.5px 12px;
        font-size: 13.5px;
        color: var(--eure-ink);
        min-width: 0;
    }
    .eure-phone-input:focus {
        outline: none;
    }

    /* Product Picker Box (Right Card) */
    .eure-picker-box {
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 18px;
    }
    .eure-picker-kicker {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--eure-ink);
        margin-bottom: 8px;
    }
    .eure-picker-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 12px;
    }
    .eure-qty-stepper {
        display: inline-flex;
        align-items: center;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 10px;
        height: 42px;
        overflow: hidden;
    }
    .eure-qty-btn {
        width: 36px;
        height: 100%;
        border: none;
        background: transparent;
        font-size: 16px;
        font-weight: 700;
        color: var(--eure-ink);
        cursor: pointer;
    }
    .eure-qty-btn:hover {
        background: var(--eure-canvas);
        color: var(--eure-ink);
    }
    .eure-qty-val {
        width: 44px;
        text-align: center;
        border: none;
        font-size: 14px;
        font-weight: 700;
        color: var(--eure-ink);
        background: transparent;
    }
    .eure-btn-add-item {
        flex: 1;
        min-width: 200px;
        height: 42px;
        background: var(--eure-brand-navy);
        color: var(--eure-surface);
        border: none;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .eure-btn-add-item:hover {
        background: var(--eure-brand-navy);
    }

    /* Selected Items Table */
    .eure-items-wrap {
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 16px;
    }
    .eure-items-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .eure-items-table th {
        background: var(--eure-canvas);
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 11px 14px;
        text-align: left;
        border-bottom: 1px solid rgba(30, 41, 59, 0.12);
    }
    .eure-items-table td {
        padding: 12px 14px;
        border-bottom: 1px solid var(--eure-canvas);
        vertical-align: middle;
    }
    .eure-items-table tbody tr:last-child td {
        border-bottom: none;
    }
    .eure-del-row {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: 1px solid transparent;
        background: transparent;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .eure-del-row:hover {
        background: var(--eure-channel-shopee);
        border-color: var(--eure-channel-shopee);
        color: var(--eure-channel-shopee);
    }

    /* Stock Warning Banner */
    .eure-stock-warn {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: color-mix(in srgb, var(--eure-channel-shopee) 10%, var(--eure-surface));
        border: 1px solid color-mix(in srgb, var(--eure-channel-shopee) 28%, var(--eure-surface));
        color: var(--eure-ink);
        padding: 12px 14px;
        border-radius: 11px;
        font-size: 12.5px;
        line-height: 1.5;
    }

    /* Summary Card (Left Bottom) */
    .eure-summary-card {
        border: 1px solid color-mix(in srgb, var(--eure-channel-web) 28%, var(--eure-surface));
        background: var(--eure-surface);
    }
    .eure-sum-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0 0 14px;
    }
    .eure-sum-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-bottom: 14px;
    }
    .eure-sum-divider {
        height: 1px;
        background: rgba(30, 41, 59, 0.12);
        margin: 14px 0 16px;
    }
    .eure-sum-total-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }
    .eure-sum-total-label {
        font-size: 15px;
        font-weight: 700;
        color: var(--eure-ink);
    }
    .eure-sum-total-val {
        font-size: 24px;
        font-weight: 800;
        color: var(--eure-ink);
        letter-spacing: -0.02em;
    }
    .eure-btn-submit {
        width: 100%;
        height: 46px;
        background: var(--eure-brand-navy);
        color: var(--eure-surface);
        border: none;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(30, 41, 59, 0.16);
        transition: all 0.18s ease;
    }
    .eure-btn-submit:hover {
        background: var(--eure-brand-navy);
        transform: translateY(-1px);
    }
</style>

<div class="eure-wrap">

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="eure-alert-success">
            <span>✓ {{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    @if (session('error'))
        <div class="eure-alert-error">
            <span>⚠ {{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="eure-alert-error">
            <span>⚠ {{ $errors->first() }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    {{-- Header Banner --}}
    <div class="eure-card eure-header">
        <div>
            <h1>Kelola Pesanan Platform</h1>
            <p>Catat pesanan yang masuk melalui WhatsApp dan Shopee serta potong stok saluran secara otomatis.</p>
        </div>
    </div>

    <form id="manualOrderForm" action="{{ url('/admin/catat-transaksi') }}" method="POST">
        @csrf
        <input type="hidden" id="selected_platform_id" name="id_platform" value="{{ $defaultPlatform->id_platform ?? '' }}">
        <div id="hiddenItemsContainer"></div>

        <div class="eure-pos-grid">

            {{-- KOLOM KIRI --}}
            <div class="eure-col-stack">

                {{-- 1. Platform Penjualan --}}
                <div class="eure-card">
                    <div class="eure-card-head">
                        <h2 class="eure-card-title">
                            <svg width="17" height="17" fill="none" stroke="var(--eure-channel-web)" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                            </svg>
                            Platform Penjualan <span class="eure-req">*</span>
                        </h2>
                        <span class="eure-card-hint">Sumber Pesanan</span>
                    </div>

                    <div class="eure-plat-choices">
                        @foreach ($channelPlatforms as $index => $plat)
                            @php
                                $pLower = strtolower(trim($plat->nama_platform));
                                if (str_contains($pLower, 'whatsapp') || str_contains($pLower, 'wa')) {
                                    $theme = 'green';
                                    $subTag = 'DIRECT CHAT';
                                    $iconBg = 'color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface))';
                                    $iconCol = 'var(--eure-channel-wa)';
                                } elseif (str_contains($pLower, 'shopee')) {
                                    $theme = 'orange';
                                    $subTag = 'MARKETPLACE';
                                    $iconBg = 'color-mix(in srgb, var(--eure-channel-shopee) 10%, var(--eure-surface))';
                                    $iconCol = 'var(--eure-channel-shopee)';
                                } else {
                                    $theme = 'blue';
                                    $subTag = 'MULTICHANNEL';
                                    $iconBg = 'color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface))';
                                    $iconCol = 'var(--eure-channel-web)';
                                }
                                $isFirst = ($index === 0);
                            @endphp

                            <div
                                class="eure-plat-option {{ $isFirst ? 'active-' . $theme : '' }}"
                                data-id="{{ $plat->id_platform }}"
                                data-name="{{ $plat->nama_platform }}"
                                data-theme="{{ $theme }}"
                                onclick="selectSalesPlatform(this)"
                            >
                                <div class="eure-plat-badge-icon" style="background:{{ $iconBg }};color:{{ $iconCol }};">
                                    @if ($theme === 'green')
                                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                        </svg>
                                    @elseif ($theme === 'orange')
                                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                    @else
                                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M2 12h20"/>
                                        </svg>
                                    @endif
                                </div>

                                <div class="eure-plat-opt-name">{{ $plat->nama_platform }}</div>
                                <div class="eure-plat-opt-sub" style="color:{{ $iconCol }};">{{ $subTag }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- 2. Data Pelanggan --}}
                <div class="eure-card">
                    <div class="eure-card-head">
                        <h2 class="eure-card-title">
                            <svg width="17" height="17" fill="none" stroke="var(--eure-channel-web)" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Data Pelanggan
                        </h2>
                    </div>

                    <div class="eure-form-grid-2" style="margin-bottom:14px;">
                        <div>
                            <label class="eure-label">Nama Lengkap Pelanggan <span class="eure-req">*</span></label>
                            <input
                                type="text"
                                name="nama_penerima"
                                value="{{ old('nama_penerima') }}"
                                placeholder="Contoh: Alya Wardhani"
                                required
                                class="eure-input"
                            >
                        </div>

                        <div>
                            <label class="eure-label">Nomor WhatsApp / HP <span class="eure-req">*</span></label>
                            <div class="eure-phone-group">
                                <span class="eure-phone-prefix">+62</span>
                                <input
                                    type="text"
                                    name="no_hp"
                                    value="{{ old('no_hp') }}"
                                    placeholder="0812-3456-7890"
                                    required
                                    class="eure-phone-input"
                                >
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="eure-label">Alamat Pengiriman <span style="color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));font-weight:400;">(Opsional)</span></label>
                        <input
                            type="text"
                            name="alamat_pengiriman"
                            value="{{ old('alamat_pengiriman') }}"
                            placeholder="Masukkan alamat lengkap tujuan pengiriman..."
                            class="eure-input"
                        >
                    </div>
                </div>

                {{-- 3. Ringkasan Biaya --}}
                <div class="eure-card eure-summary-card">
                    <h2 class="eure-sum-title">Ringkasan Biaya</h2>

                    <div class="eure-sum-row">
                        <span id="summaryItemCountLabel">Subtotal Produk (0 item)</span>
                        <span id="summarySubtotalText" style="font-weight:700;color:var(--eure-ink);">Rp 0</span>
                    </div>

                    <div class="eure-sum-divider"></div>

                    <div class="eure-sum-total-row">
                        <span class="eure-sum-total-label">Total Pembayaran</span>
                        <span id="summaryTotalText" class="eure-sum-total-val">Rp 0</span>
                    </div>

                    <button type="submit" class="eure-btn-submit">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        Simpan Transaksi &amp; Potong Stok
                    </button>
                </div>

            </div>

            {{-- KOLOM KANAN --}}
            <div class="eure-col-stack">

                {{-- 1. Pilih Produk & Potong Stok --}}
                <div class="eure-card">
                    <div class="eure-card-head">
                        <h2 class="eure-card-title">
                            <svg width="17" height="17" fill="none" stroke="var(--eure-channel-web)" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Pilih Produk &amp; Potong Stok
                        </h2>
                    </div>

                    <div class="eure-picker-box">
                        <div class="eure-picker-kicker">CARI PRODUK</div>
                        <select id="productPickerSelect" class="eure-select">
                            @foreach ($allProducts as $prd)
                                @php
                                    $initStok = $defaultPlatform ? ($stockMatrix[$prd->id_produk][$defaultPlatform->id_platform] ?? 0) : 0;
                                @endphp
                                <option
                                    value="{{ $prd->id_produk }}"
                                    data-name="{{ $prd->nama_produk }}"
                                    data-price="{{ (int) $prd->harga }}"
                                >
                                    {{ $prd->nama_produk }} — Rp {{ number_format((float) $prd->harga, 0, ',', '.') }} (Stok: {{ $initStok }} pcs)
                                </option>
                            @endforeach
                        </select>

                        <div class="eure-picker-actions">
                            <div class="eure-qty-stepper">
                                <button type="button" class="eure-qty-btn" onclick="changePickerQty(-1)">−</button>
                                <input type="number" id="pickerQtyInput" value="1" min="1" class="eure-qty-val">
                                <button type="button" class="eure-qty-btn" onclick="changePickerQty(1)">+</button>
                            </div>

                            <button type="button" class="eure-btn-add-item" onclick="addProductToOrder()">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v8m-4-4h8"/>
                                </svg>
                                + Tambah Produk Ke Pesanan
                            </button>
                        </div>
                    </div>

                    <div class="eure-items-wrap">
                        <table class="eure-items-table">
                            <thead>
                                <tr>
                                    <th>Item Produk</th>
                                    <th style="text-align:center;">Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                    <th style="text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="orderItemsTableBody">
                                <tr id="emptyItemsRow">
                                    <td colspan="5" style="text-align:center;padding:24px;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                                        Belum ada produk ditambahkan. Pilih produk di atas lalu klik <strong>+ Tambah Produk Ke Pesanan</strong>.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="eure-stock-warn">
                        <svg width="17" height="17" fill="none" stroke="var(--eure-channel-shopee)" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <strong>Peringatan Alokasi Stok:</strong> Stok channel <strong id="warnPlatformName">{{ $defaultPlatform->nama_platform ?? 'Platform' }}</strong> akan otomatis dipotong <strong id="warnTotalQty">0 pcs</strong> setelah transaksi disimpan.
                        </div>
                    </div>
                </div>

                {{-- 2. Informasi Pembayaran --}}
                <div class="eure-card">
                    <div class="eure-card-head">
                        <h2 class="eure-card-title">
                            <svg width="17" height="17" fill="none" stroke="var(--eure-channel-web)" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>
                            </svg>
                            Informasi Pembayaran
                        </h2>
                    </div>

                    <div>
                        <label class="eure-label">Metode Pembayaran <span class="eure-req">*</span></label>
                        <select name="metode_pembayaran" required class="eure-select">
                            <option value="Transfer BCA">Transfer BCA</option>
                            <option value="QRIS">QRIS</option>
                            <option value="COD / Tunai">Tunai</option>
                        </select>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
    const stockMatrix = @json($stockMatrix);
    let currentPlatformId = "{{ $defaultPlatform->id_platform ?? '' }}";
    let currentPlatformName = "{{ $defaultPlatform->nama_platform ?? 'Platform' }}";
    let cartItems = [];

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    // 1. Pilih Platform Penjualan (WhatsApp / Shopee)
    function selectSalesPlatform(el) {
        document.querySelectorAll('.eure-plat-option').forEach(card => {
            card.classList.remove('active-green', 'active-orange', 'active-blue');
        });

        const theme = el.getAttribute('data-theme');
        el.classList.add('active-' + theme);

        currentPlatformId = el.getAttribute('data-id');
        currentPlatformName = el.getAttribute('data-name');

        document.getElementById('selected_platform_id').value = currentPlatformId;
        document.getElementById('warnPlatformName').textContent = currentPlatformName;

        refreshDropdownStockLabels();
    }

    // Perbarui label sisa stok pada dropdown produk sesuai platform aktif
    function refreshDropdownStockLabels() {
        const select = document.getElementById('productPickerSelect');
        Array.from(select.options).forEach(opt => {
            const idPrd = opt.value;
            const name = opt.getAttribute('data-name');
            const price = opt.getAttribute('data-price');
            const stok = (stockMatrix[idPrd] && stockMatrix[idPrd][currentPlatformId] !== undefined)
                ? stockMatrix[idPrd][currentPlatformId]
                : 0;
            opt.textContent = `${name} — ${formatRupiah(price)} (Stok: ${stok} pcs)`;
        });
    }

    // 2. Stepper Qty Produk
    function changePickerQty(delta) {
        const input = document.getElementById('pickerQtyInput');
        const next = Math.max(1, parseInt(input.value || 1, 10) + delta);
        input.value = next;
    }

    // 3. Tambah Produk ke Tabel Pesanan
    function addProductToOrder() {
        const select = document.getElementById('productPickerSelect');
        if (!select.value) return;

        const opt = select.options[select.selectedIndex];
        const id_produk = select.value;
        const nama_produk = opt.getAttribute('data-name');
        const harga = parseInt(opt.getAttribute('data-price') || 0, 10);
        const qty = Math.max(1, parseInt(document.getElementById('pickerQtyInput').value || 1, 10));

        const stokTersedia = (stockMatrix[id_produk] && stockMatrix[id_produk][currentPlatformId] !== undefined)
            ? stockMatrix[id_produk][currentPlatformId]
            : 0;

        const existingIndex = cartItems.findIndex(item => item.id_produk === id_produk);
        const totalQtyDiminta = qty + (existingIndex >= 0 ? cartItems[existingIndex].qty : 0);

        if (totalQtyDiminta > stokTersedia) {
            alert(`Stok ${nama_produk} di ${currentPlatformName} tidak mencukupi (Tersedia: ${stokTersedia} pcs).`);
            return;
        }

        if (existingIndex >= 0) {
            cartItems[existingIndex].qty += qty;
        } else {
            cartItems.push({ id_produk, nama_produk, harga, qty });
        }

        document.getElementById('pickerQtyInput').value = 1;
        renderOrderItems();
    }

    // 4. Hapus Baris Produk
    function removeCartItem(index) {
        cartItems.splice(index, 1);
        renderOrderItems();
    }

    // 5. Render Tabel Item, Hidden Inputs & Ringkasan Biaya
    function renderOrderItems() {
        const tbody = document.getElementById('orderItemsTableBody');
        const hiddenContainer = document.getElementById('hiddenItemsContainer');
        tbody.innerHTML = '';
        hiddenContainer.innerHTML = '';

        let totalQty = 0;
        let totalAmount = 0;

        if (cartItems.length === 0) {
            tbody.innerHTML = `
                <tr id="emptyItemsRow">
                    <td colspan="5" style="text-align:center;padding:24px;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                        Belum ada produk ditambahkan. Pilih produk di atas lalu klik <strong>+ Tambah Produk Ke Pesanan</strong>.
                    </td>
                </tr>
            `;
        } else {
            cartItems.forEach((item, idx) => {
                const subtotal = item.harga * item.qty;
                totalQty += item.qty;
                totalAmount += subtotal;

                tbody.innerHTML += `
                    <tr>
                        <td style="font-weight:700;color:var(--eure-ink);">${item.nama_produk}</td>
                        <td style="text-align:center;font-weight:700;color:var(--eure-ink);">${item.qty}</td>
                        <td style="color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">${formatRupiah(item.harga)}</td>
                        <td style="font-weight:700;color:var(--eure-ink);">${formatRupiah(subtotal)}</td>
                        <td style="text-align:center;">
                            <button type="button" class="eure-del-row" onclick="removeCartItem(${idx})" title="Hapus Item">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                `;

                hiddenContainer.innerHTML += `
                    <input type="hidden" name="items[${idx}][id_produk]" value="${item.id_produk}">
                    <input type="hidden" name="items[${idx}][jumlah]" value="${item.qty}">
                    <input type="hidden" name="items[${idx}][harga]" value="${item.harga}">
                `;
            });
        }

        document.getElementById('summaryItemCountLabel').textContent = `Subtotal Produk (${totalQty} item)`;
        document.getElementById('summarySubtotalText').textContent = formatRupiah(totalAmount);
        document.getElementById('summaryTotalText').textContent = formatRupiah(totalAmount);
        document.getElementById('warnTotalQty').textContent = `${totalQty} pcs`;
    }

    // Validasi sebelum kirim form
    document.getElementById('manualOrderForm').addEventListener('submit', function (e) {
        if (cartItems.length === 0) {
            e.preventDefault();
            alert('Silakan tambahkan minimal 1 produk ke pesanan terlebih dahulu.');
        }
    });
</script>
@endsection

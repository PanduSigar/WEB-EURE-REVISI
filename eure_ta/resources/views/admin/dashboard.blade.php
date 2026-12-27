@extends('layouts.admin')

@section('content')
@php
    Carbon\Carbon::setLocale('id');
    $tanggalTerpilih = ($selectedDate ?? Carbon\Carbon::now())->translatedFormat('l, d F Y');
    $tanggalSingkat  = ($selectedDate ?? Carbon\Carbon::now())->translatedFormat('d M Y');
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .eure-dash {
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        max-width: 1320px;
        margin: 0 auto;
        padding-bottom: 48px;
        color: var(--eure-ink);
    }
    .eure-dash * {
        font-family: inherit;
        box-sizing: border-box;
    }
    .eure-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        box-shadow: 0 1px 2px rgba(30, 41, 59, 0.03);
    }

    /* 1. Top Header Banner */
    .eure-hero {
        padding: 24px 28px;
        margin-bottom: 28px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }
    .eure-hero h1 {
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -0.025em;
        color: var(--eure-ink);
        margin: 0;
        line-height: 1.25;
    }
    .eure-hero p {
        font-size: 13.5px;
        font-weight: 400;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin: 6px 0 0;
        line-height: 1.5;
    }
    .eure-hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    /* Interactive Date Picker Pill */
    .eure-date-pill {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        color: var(--eure-ink);
        padding: 10px 16px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.18s ease;
        user-select: none;
    }
    .eure-date-pill:hover {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        border-color: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-brand-navy);
        box-shadow: 0 2px 8px rgba(30, 41, 59, 0.08);
    }
    .eure-date-native {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        border: none;
    }
    .eure-btn-today {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        border: 1px solid color-mix(in srgb, var(--eure-channel-web) 28%, var(--eure-surface));
        color: var(--eure-channel-web);
        text-decoration: none;
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 600;
        transition: all 0.15s ease;
    }
    .eure-btn-today:hover {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-brand-navy);
    }

    /* Section Header */
    .eure-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        padding: 0 2px;
    }
    .eure-section-title {
        font-size: 16px;
        font-weight: 700;
        letter-spacing: -0.015em;
        color: var(--eure-ink);
        margin: 0;
    }
    .eure-section-link {
        font-size: 13px;
        font-weight: 600;
        color: var(--eure-channel-web);
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .eure-section-link:hover {
        color: var(--eure-channel-web);
        text-decoration: underline;
    }

    /* 2. Grid 4 Kartu Ringkasan Pesanan */
    .eure-order-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
        margin-bottom: 30px;
    }
    @media (min-width: 640px) {
        .eure-order-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (min-width: 1024px) {
        .eure-order-grid { grid-template-columns: repeat(4, 1fr); }
    }
    .eure-order-card {
        padding: 20px 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.18s ease;
    }
    .eure-order-card:hover {
        border-color: rgba(30, 41, 59, 0.12);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(30, 41, 59, 0.05);
    }
    .eure-order-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .eure-order-label {
        font-size: 13px;
        font-weight: 600;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }
    .eure-order-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .eure-order-metric {
        display: flex;
        align-items: baseline;
        gap: 6px;
        margin: 14px 0 16px;
    }
    .eure-order-num {
        font-size: 28px;
        font-weight: 700;
        letter-spacing: -0.03em;
        color: var(--eure-ink);
        line-height: 1;
    }
    .eure-order-unit {
        font-size: 13px;
        font-weight: 500;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }
    .eure-order-pill {
        align-self: flex-start;
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    /* 3. Grid 3 Kartu Ringkasan Stok Platform */
    .eure-plat-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 18px;
        margin-bottom: 30px;
    }
    @media (min-width: 768px) {
        .eure-plat-grid { grid-template-columns: repeat(3, 1fr); }
    }
    .eure-plat-card {
        padding: 22px 24px;
        position: relative;
        overflow: hidden;
        transition: all 0.18s ease;
    }
    .eure-plat-card:hover {
        border-color: rgba(30, 41, 59, 0.12);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(30, 41, 59, 0.05);
    }
    .eure-plat-accent {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
    }
    .eure-plat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .eure-plat-brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .eure-plat-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .eure-plat-title {
        font-size: 15px;
        font-weight: 700;
        letter-spacing: -0.01em;
        color: var(--eure-ink);
        line-height: 1.25;
    }
    .eure-plat-sub {
        font-size: 12px;
        font-weight: 500;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-top: 2px;
    }
    .eure-plat-tag {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
        flex-shrink: 0;
    }
    .eure-plat-divider {
        height: 1px;
        background: var(--eure-canvas);
        margin: 16px 0 14px;
    }
    .eure-plat-stats {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .eure-plat-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
    }
    .eure-plat-row-key {
        font-weight: 500;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }
    .eure-plat-row-val {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--eure-ink);
    }

    /* 4. Tabel Transaksi */
    .eure-tx-card {
        overflow: hidden;
    }
    .eure-tx-top {
        padding: 22px 24px 16px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }
    .eure-tx-top h2 {
        font-size: 16.5px;
        font-weight: 700;
        letter-spacing: -0.015em;
        color: var(--eure-ink);
        margin: 0;
    }
    .eure-tx-top p {
        font-size: 13px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin: 4px 0 0;
    }
    .eure-tx-tools {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .eure-search-box {
        position: relative;
        width: 240px;
    }
    .eure-search-box svg {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        pointer-events: none;
    }
    .eure-search-box input {
        width: 100%;
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 10px;
        padding: 8.5px 12px 8.5px 34px;
        font-size: 13px;
        color: var(--eure-ink);
        background: var(--eure-canvas);
        transition: all 0.15s ease;
    }
    .eure-search-box input:focus {
        outline: none;
        background: var(--eure-surface);
        border-color: var(--eure-channel-web);
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.1);
    }
    .eure-btn-export {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        color: var(--eure-ink);
        text-decoration: none;
        padding: 8.5px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.15s ease;
    }
    .eure-btn-export:hover {
        background: var(--eure-canvas);
        border-color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        color: var(--eure-ink);
    }

    /* Filter Pills Platform */
    .eure-filter-bar {
        padding: 0 24px 18px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 1px solid var(--eure-canvas);
    }
    .eure-tab-pill {
        border: 1px solid rgba(30, 41, 59, 0.12);
        background: var(--eure-canvas);
        color: var(--eure-ink);
        padding: 7px 14px;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .eure-tab-pill:hover {
        background: var(--eure-canvas);
        color: var(--eure-ink);
    }
    .eure-tab-pill.active[data-plat="all"] {
        background: var(--eure-ink);
        border-color: var(--eure-ink);
        color: var(--eure-surface);
    }
    .eure-tab-pill.active[data-plat="web"] {
        background: var(--eure-channel-web);
        border-color: var(--eure-channel-web);
        color: var(--eure-surface);
    }
    .eure-tab-pill.active[data-plat="shopee"] {
        background: color-mix(in srgb, var(--eure-channel-shopee) 10%, var(--eure-surface));
        border-color: var(--eure-channel-shopee);
        color: var(--eure-ink);
    }
    .eure-tab-pill.active[data-plat="whatsapp"] {
        background: color-mix(in srgb, var(--eure-channel-wa) 10%, var(--eure-surface));
        border-color: var(--eure-channel-wa);
        color: var(--eure-ink);
    }

    /* Table */
    .eure-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .eure-table th {
        background: var(--eure-canvas);
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 13px 22px;
        text-align: left;
        border-bottom: 1px solid rgba(30, 41, 59, 0.12);
        white-space: nowrap;
    }
    .eure-table td {
        padding: 14px 22px;
        border-bottom: 1px solid var(--eure-canvas);
        vertical-align: middle;
    }
    .eure-table tbody tr:last-child td {
        border-bottom: none;
    }
    .eure-table tbody tr:hover td {
        background: var(--eure-canvas);
    }

    /* Badges Tabel */
    .badge-plat-web {
        display: inline-block;
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-channel-web);
        padding: 3.5px 9px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
    }
    .badge-plat-shopee {
        display: inline-block;
        background: color-mix(in srgb, var(--eure-channel-shopee) 10%, var(--eure-surface));
        color: var(--eure-ink);
        border: 1px solid color-mix(in srgb, var(--eure-channel-shopee) 28%, var(--eure-surface));
        padding: 3.5px 9px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
    }
    .badge-plat-wa {
        display: inline-block;
        background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        color: var(--eure-ink);
        border: 1px solid color-mix(in srgb, var(--eure-channel-wa) 28%, var(--eure-surface));
        padding: 3.5px 9px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
    }
    .badge-pay {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        color: var(--eure-ink);
        padding: 4px 10px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-st-pending  { background: color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface)); color: var(--eure-channel-shopee); padding: 4px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 600; white-space: nowrap; }
    .badge-st-process  { background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); color: var(--eure-channel-web); padding: 4px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 600; white-space: nowrap; }
    .badge-st-shipped  { background: color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface)); color: var(--eure-channel-shopee); padding: 4px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 600; white-space: nowrap; }
    .badge-st-done     { background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface)); color: var(--eure-channel-wa); padding: 4px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 600; white-space: nowrap; }
    .badge-st-cancel   { background: color-mix(in srgb, var(--eure-status-critical) 10%, var(--eure-surface)); color: var(--eure-status-critical); border: 1px solid color-mix(in srgb, var(--eure-status-critical) 28%, var(--eure-surface)); padding: 4px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 600; white-space: nowrap; }
</style>

<div class="eure-dash">

    {{-- 1. Top Header Modern dengan Pemilih Tanggal Interaktif --}}
    <div class="eure-card eure-hero">
        <div>
            <h1>Selamat Datang, Admin EURE</h1>
            <p>Pantau aktivitas pesanan, ketersediaan stok per platform, dan riwayat transaksi penjualan EURE.</p>
        </div>

        <form id="dashboardDateForm" action="{{ url('/admin/dashboard') }}" method="GET" class="eure-hero-actions">
            @if (!($isToday ?? true))
                <a href="{{ url('/admin/dashboard') }}" class="eure-btn-today">
                    ↺ Hari Ini
                </a>
            @endif

            <div class="eure-date-pill" onclick="openDashboardCalendar()" title="Klik untuk memilih tanggal">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
                <span>{{ $tanggalTerpilih }}</span>
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));margin-left:2px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>

                <input
                    type="date"
                    id="dashboardDateInput"
                    name="tanggal"
                    value="{{ $tanggalValue ?? date('Y-m-d') }}"
                    class="eure-date-native"
                    onchange="document.getElementById('dashboardDateForm').submit()"
                >
            </div>
        </form>
    </div>

    {{-- 2. Section: Ringkasan Pesanan (4 Kartu) --}}
    <div class="eure-section-head">
        <h2 class="eure-section-title">
            {{ ($isToday ?? true) ? 'Ringkasan Pesanan Hari Ini' : 'Ringkasan Pesanan (' . $tanggalSingkat . ')' }}
        </h2>
        <a href="{{ url('/admin/pesanan') }}" class="eure-section-link">Kelola Pesanan →</a>
    </div>

    <div class="eure-order-grid">
        {{-- Card 1: Orderan Masuk --}}
        <div class="eure-card eure-order-card">
            <div class="eure-order-top">
                <span class="eure-order-label">Orderan Masuk</span>
                <span class="eure-order-icon" style="background:color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface));color:var(--eure-channel-shopee);">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                </span>
            </div>
            <div class="eure-order-metric">
                <span class="eure-order-num">{{ $orderSummary['masuk'] }}</span>
                <span class="eure-order-unit">Pesanan</span>
            </div>
            <span class="eure-order-pill" style="background:color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface));color:var(--eure-channel-shopee);">BELUM BAYAR</span>
        </div>

        {{-- Card 2: Orderan Diproses --}}
        <div class="eure-card eure-order-card">
            <div class="eure-order-top">
                <span class="eure-order-label">Orderan Diproses</span>
                <span class="eure-order-icon" style="background:color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));color:var(--eure-channel-web);">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </span>
            </div>
            <div class="eure-order-metric">
                <span class="eure-order-num">{{ $orderSummary['diproses'] }}</span>
                <span class="eure-order-unit">Pesanan</span>
            </div>
            <span class="eure-order-pill" style="background:color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));color:var(--eure-channel-web);">SEDANG DIKEMAS</span>
        </div>

        {{-- Card 3: Orderan Dikirim --}}
        <div class="eure-card eure-order-card">
            <div class="eure-order-top">
                <span class="eure-order-label">Orderan Dikirim</span>
                <span class="eure-order-icon" style="background:color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface));color:var(--eure-channel-shopee);">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                    </svg>
                </span>
            </div>
            <div class="eure-order-metric">
                <span class="eure-order-num">{{ $orderSummary['dikirim'] }}</span>
                <span class="eure-order-unit">Pesanan</span>
            </div>
            <span class="eure-order-pill" style="background:color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface));color:var(--eure-channel-shopee);">DALAM PENGIRIMAN</span>
        </div>

        {{-- Card 4: Orderan Selesai --}}
        <div class="eure-card eure-order-card">
            <div class="eure-order-top">
                <span class="eure-order-label">Orderan Selesai</span>
                <span class="eure-order-icon" style="background:color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));color:var(--eure-channel-wa);">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <div class="eure-order-metric">
                <span class="eure-order-num">{{ $orderSummary['selesai'] }}</span>
                <span class="eure-order-unit">Pesanan</span>
            </div>
            <span class="eure-order-pill" style="background:color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));color:var(--eure-channel-wa);">BERHASIL TERKIRIM</span>
        </div>
    </div>

    {{-- 3. Section: Ringkasan Stok Platform (Web Biru, Shopee Oren, WhatsApp Hijau) --}}
    <div class="eure-section-head">
        <h2 class="eure-section-title">Ringkasan Stok Platform</h2>
        <a href="{{ url('/admin/stok') }}" class="eure-section-link">Kelola Stok →</a>
    </div>

    <div class="eure-plat-grid">
        @foreach ($platformCards as $plat)
            @php
                if ($plat['theme'] === 'orange') {
                    $accentBg   = 'var(--eure-channel-shopee)';
                    $iconBg     = 'color-mix(in srgb, var(--eure-channel-shopee) 10%, var(--eure-surface))';
                    $iconColor  = 'var(--eure-channel-shopee)';
                    $tagBg      = 'color-mix(in srgb, var(--eure-channel-shopee) 10%, var(--eure-surface))';
                    $tagColor   = 'var(--eure-ink)';
                    $subLabel   = 'Saluran Marketplace';
                    $critColor  = 'var(--eure-status-critical)';
                } elseif ($plat['theme'] === 'green') {
                    $accentBg   = 'var(--eure-channel-wa)';
                    $iconBg     = 'color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface))';
                    $iconColor  = 'var(--eure-channel-wa)';
                    $tagBg      = 'color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface))';
                    $tagColor   = 'var(--eure-channel-wa)';
                    $subLabel   = 'Chat & Order Langsung';
                    $critColor  = 'var(--eure-status-critical)';
                } else {
                    $accentBg   = 'var(--eure-channel-web)';
                    $iconBg     = 'color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface))';
                    $iconColor  = 'var(--eure-channel-web)';
                    $tagBg      = 'color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface))';
                    $tagColor   = 'var(--eure-channel-web)';
                    $subLabel   = 'Etalase E-Commerce';
                    $critColor  = 'var(--eure-status-critical)';
                }
            @endphp

            <div class="eure-card eure-plat-card">
                <div class="eure-plat-accent" style="background:{{ $accentBg }};"></div>

                <div class="eure-plat-header">
                    <div class="eure-plat-brand">
                        <div class="eure-plat-icon" style="background:{{ $iconBg }};color:{{ $iconColor }};">
                            @if ($plat['theme'] === 'orange')
                                <svg width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            @elseif ($plat['theme'] === 'green')
                                <svg width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            @else
                                <svg width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>
                                </svg>
                            @endif
                        </div>
                        <div>
                            <div class="eure-plat-title">{{ $plat['label'] }}</div>
                            <div class="eure-plat-sub">{{ $subLabel }}</div>
                        </div>
                    </div>

                    <span class="eure-plat-tag" style="background:{{ $tagBg }};color:{{ $tagColor }};">
                        {{ $plat['badge'] }}
                    </span>
                </div>

                <div class="eure-plat-divider"></div>

                <div class="eure-plat-stats">
                    <div class="eure-plat-row">
                        <span class="eure-plat-row-key">Alokasi Stok</span>
                        <span class="eure-plat-row-val">{{ number_format($plat['total_stok'], 0, ',', '.') }} Pcs</span>
                    </div>

                    <div class="eure-plat-row">
                        <span class="eure-plat-row-key">Kondisi</span>
                        @if ($plat['produk_kritis'] > 0)
                            <span style="font-size:12.5px;font-weight:700;color:{{ $critColor }};">
                                ⓘ {{ $plat['produk_kritis'] }} Produk Kritis
                            </span>
                        @else
                            <span style="font-size:12.5px;font-weight:700;color:var(--eure-channel-web);">
                                ✓ Stok Aman
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- 4. Section: Daftar Transaksi sesuai Tanggal Terpilih --}}
    <div class="eure-card eure-tx-card">
        <div class="eure-tx-top">
            <div>
                <h2>{{ ($isToday ?? true) ? 'Transaksi Hari Ini' : 'Transaksi Tanggal ' . $tanggalSingkat }}</h2>
                <p>Daftar transaksi dari seluruh platform penjualan pada {{ $tanggalTerpilih }}.</p>
            </div>

            <div class="eure-tx-tools">
                <div class="eure-search-box">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input type="text" id="searchTxInput" placeholder="Cari transaksi...">
                </div>

                <a href="{{ url('/admin/export/transaksi') }}" class="eure-btn-export">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
                    </svg>
                    Ekspor CSV
                </a>
            </div>
        </div>

        {{-- Filter Pill Platform --}}
        <div class="eure-filter-bar" id="platformFilterTabs">
            <button type="button" data-plat="all" class="eure-tab-pill active">
                Semua Platform ({{ $platformCounts['all'] }})
            </button>
            <button type="button" data-plat="web" class="eure-tab-pill">
                Web ({{ $platformCounts['web'] }})
            </button>
            <button type="button" data-plat="shopee" class="eure-tab-pill">
                Shopee ({{ $platformCounts['shopee'] }})
            </button>
            <button type="button" data-plat="whatsapp" class="eure-tab-pill">
                WhatsApp ({{ $platformCounts['whatsapp'] }})
            </button>
        </div>

        <div style="overflow-x:auto;">
            <table class="eure-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>ID Pesanan</th>
                        <th>Platform</th>
                        <th>Nama Pelanggan</th>
                        <th>Produk Dipesan</th>
                        <th>Metode Pembayaran</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="txTableBody">
                    @forelse ($orders as $order)
                        @php
                            $idOrder = $order->id_pesanan ?? $order->id;
                            $kodeOrder = $order->kode_pesanan ?? ('#EUR-' . str_pad((string) $idOrder, 5, '0', STR_PAD_LEFT));
                            if (!str_starts_with($kodeOrder, '#')) {
                                $kodeOrder = '#' . $kodeOrder;
                            }

                            $waktu = optional($order->created_at)->format('H:i') ?? '-';

                            $namaPlatAsli = $order->platform->nama_platform ?? 'Website';
                            $platLower = strtolower(trim($namaPlatAsli));
                            if (str_contains($platLower, 'shopee')) {
                                $platKey = 'shopee';
                                $platBadgeClass = 'badge-plat-shopee';
                                $platBadgeText = 'SHOPEE';
                            } elseif (str_contains($platLower, 'whatsapp') || str_contains($platLower, 'wa')) {
                                $platKey = 'whatsapp';
                                $platBadgeClass = 'badge-plat-wa';
                                $platBadgeText = 'WHATSAPP';
                            } else {
                                $platKey = 'web';
                                $platBadgeClass = 'badge-plat-web';
                                $platBadgeText = 'WEB';
                            }

                            $namaPelanggan = $order->pelanggan->nama
                                ?? $order->user->name
                                ?? $order->nama_penerima
                                ?? 'Pelanggan';

                            $produkList = [];
                            if (isset($order->detailPesanan) && $order->detailPesanan->count() > 0) {
                                foreach ($order->detailPesanan as $det) {
                                    $qty = $det->jumlah ?? $det->qty ?? 1;
                                    $nmPrd = $det->produk->nama_produk ?? 'Produk Eure';
                                    $produkList[] = "{$qty}× {$nmPrd}";
                                }
                            }
                            $ringkasanProduk = count($produkList) > 0 ? implode(', ', $produkList) : 'Item Pesanan Eure';

                            $metodeBayar = $order->pembayaran->metode_pembayaran
                                ?? $order->pembayaran->metode
                                ?? $order->metode_pembayaran
                                ?? 'Transfer / QRIS';

                            $totalBayar = $order->total_harga ?? $order->total_bayar ?? $order->total ?? 0;

                            $rawStatus = (string) ($order->{$kolomStatus} ?? 'diproses');
                            $stLower = strtolower(trim($rawStatus));
                            if (in_array($stLower, ['belum_bayar', 'belum bayar', 'menunggu_pembayaran', 'menunggu pembayaran', 'pending'])) {
                                $stClass = 'badge-st-pending';
                                $stLabel = 'Belum Bayar';
                            } elseif (in_array($stLower, ['dikirim', 'dalam pengiriman', 'shipped'])) {
                                $stClass = 'badge-st-shipped';
                                $stLabel = 'Dikirim';
                            } elseif (in_array($stLower, ['selesai', 'berhasil terkirim', 'delivered', 'completed'])) {
                                $stClass = 'badge-st-done';
                                $stLabel = 'Selesai';
                            } elseif (in_array($stLower, ['dibatalkan', 'batal', 'cancelled'])) {
                                $stClass = 'badge-st-cancel';
                                $stLabel = 'Dibatalkan';
                            } else {
                                $stClass = 'badge-st-process';
                                $stLabel = 'Diproses';
                            }
                        @endphp

                        <tr data-plat="{{ $platKey }}">
                            <td style="color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));font-weight:500;">{{ $waktu }}</td>
                            <td style="font-weight:700;color:var(--eure-ink);">{{ $kodeOrder }}</td>
                            <td>
                                <span class="{{ $platBadgeClass }}">{{ $platBadgeText }}</span>
                            </td>
                            <td style="font-weight:600;color:var(--eure-ink);">{{ $namaPelanggan }}</td>
                            <td style="color:var(--eure-ink);max-width:250px;">
                                <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $ringkasanProduk }}">
                                    {{ $ringkasanProduk }}
                                </div>
                            </td>
                            <td>
                                <span class="badge-pay">
                                    💳 {{ ucfirst($metodeBayar) }}
                                </span>
                            </td>
                            <td style="font-weight:700;color:var(--eure-ink);white-space:nowrap;">
                                Rp {{ number_format((float) $totalBayar, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="{{ $stClass }}">{{ $stLabel }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:38px;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                                Belum ada transaksi pada tanggal <strong>{{ $tanggalTerpilih }}</strong>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Buka popup kalender saat pil tanggal diklik
    function openDashboardCalendar() {
        const input = document.getElementById('dashboardDateInput');
        if (typeof input.showPicker === 'function') {
            input.showPicker();
        } else {
            input.focus();
            input.click();
        }
    }

    // Filter Tab Platform & Live Search Tabel
    const platTabs = document.querySelectorAll('#platformFilterTabs .eure-tab-pill');
    const searchTxInput = document.getElementById('searchTxInput');
    const txRows = document.querySelectorAll('#txTableBody tr[data-plat]');
    let selectedPlat = 'all';

    function filterTransactions() {
        const keyword = searchTxInput.value.toLowerCase().trim();
        txRows.forEach(row => {
            const rowPlat = row.getAttribute('data-plat');
            const rowText = row.textContent.toLowerCase();

            const matchPlat = (selectedPlat === 'all') || (rowPlat === selectedPlat);
            const matchText = rowText.includes(keyword);

            row.style.display = (matchPlat && matchText) ? '' : 'none';
        });
    }

    platTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            platTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            selectedPlat = tab.getAttribute('data-plat');
            filterTransactions();
        });
    });

    searchTxInput.addEventListener('input', filterTransactions);
</script>
@endsection
@extends('layouts.owner')

@section('content')
<div class="eure-dashboard-wrap">
    <!-- Header Selamat Datang & Pilihan Tanggal Interaktif -->
    <div class="eure-page-header">
        <div>
            <h1 class="eure-page-title">Selamat Datang, Pemilik EURE</h1>
            <p class="eure-page-subtitle">Pantau aktivitas pesanan, ketersediaan stok per platform, dan riwayat transaksi penjualan EURE.</p>
        </div>
        <div class="eure-date-dropdown-wrap">
            <form method="GET" action="{{ route('owner.dashboard') }}" id="dateFilterForm">
                @php
                    $selectedDateRaw = request('tanggal', \Carbon\Carbon::now()->format('Y-m-d'));
                    try {
                        $selectedCarbon = \Carbon\Carbon::parse($selectedDateRaw)->locale('id');
                    } catch (\Throwable $e) {
                        $selectedCarbon = \Carbon\Carbon::now()->locale('id');
                    }
                    $selectedDate = $selectedCarbon->format('Y-m-d');
                    $formattedDisplay = $selectedCarbon->translatedFormat('l, d F Y');
                @endphp
                <input type="hidden" id="realDatePicker" name="tanggal" value="{{ $selectedDate }}">
                <button
                    type="button"
                    id="ownerDateTrigger"
                    class="eure-date-selector"
                    aria-expanded="false"
                    aria-controls="ownerCalendarPopover"
                    aria-haspopup="dialog"
                >
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span class="eure-date-display-text">{{ $formattedDisplay }}</span>
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true" style="color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas)); margin-left: 2px;">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div id="ownerCalendarPopover" class="eure-cal-popover" role="dialog" aria-label="Pilih tanggal, bulan, dan tahun" hidden>
                    <div class="eure-cal-head">
                        <button type="button" id="calPrevMonth" class="eure-cal-nav" aria-label="Bulan sebelumnya">&lsaquo;</button>
                        <div class="eure-cal-selects">
                            <select id="calMonthSelect" class="eure-cal-select" aria-label="Pilih bulan"></select>
                            <select id="calYearSelect" class="eure-cal-select" aria-label="Pilih tahun"></select>
                        </div>
                        <button type="button" id="calNextMonth" class="eure-cal-nav" aria-label="Bulan berikutnya">&rsaquo;</button>
                    </div>
                    <div class="eure-cal-weekdays" aria-hidden="true">
                        <span>Min</span>
                        <span>Sen</span>
                        <span>Sel</span>
                        <span>Rab</span>
                        <span>Kam</span>
                        <span>Jum</span>
                        <span>Sab</span>
                    </div>
                    <div id="calDaysGrid" class="eure-cal-days"></div>
                    <div class="eure-cal-footer">
                        <button type="button" id="calTodayBtn" class="eure-cal-today">Hari Ini</button>
                        <button type="button" id="calCloseBtn" class="eure-cal-close">Tutup</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Ringkasan Statistik Utama (3 Kartu Identik Admin) -->
    <div class="eure-stats-grid">
        <div class="eure-stat-card">
            <div class="eure-stat-label">PEMASUKAN HARI INI</div>
            <div class="eure-stat-value">Rp {{ number_format($totalPemasukan ?? 1450000, 0, ',', '.') }}</div>
            <div class="eure-stat-trend positive">
                <span class="dot"></span> +12 Transaksi Hari Ini
            </div>
        </div>

        <div class="eure-stat-card">
            <div class="eure-stat-label">TOTAL TRANSAKSI HARI INI</div>
            <div class="eure-stat-value">18 <span class="unit-text">Pesanan</span></div>
            <div class="eure-stat-sub">18 Pesanan Successful (0 Gagal / 0 Dibatalkan)</div>
            <div class="eure-stat-chips">
                <span class="chip">Web: <strong>9</strong></span>
                <span class="chip">Shopee: <strong>6</strong></span>
                <span class="chip">WA: <strong>3</strong></span>
            </div>
        </div>

        <div class="eure-stat-card">
            <div class="eure-stat-head-icon">
                <div class="eure-stat-label">TOTAL HIJAB TERJUAL</div>
                <svg width="16" height="16" fill="none" stroke="color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas))" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8v13H3V8M1 3h22v5H1zM10 12h4"/>
                </svg>
            </div>
            <div class="eure-stat-value">680 <span class="unit-text">Pcs</span></div>
            <div class="eure-stat-desc">Akumulasi item produk terjual dari semua saluran</div>
        </div>
    </div>

    <!-- Card Stok Platform (Warna Border Atas Kustom: Web=Biru, Shopee=Oren, WA=Hijau) -->
    <div class="eure-platform-stock-grid">
        <!-- Web Store Card (Biru) -->
        <div class="eure-stock-card border-web">
            <div class="stock-card-header">
                <div class="stock-title-wrap">
                    <div class="stock-icon-box web-bg">
                        <svg width="18" height="18" fill="none" stroke="var(--eure-channel-web)" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    </div>
                    <div>
                        <h4 class="stock-card-title">Web Store</h4>
                        <p class="stock-card-subtitle">Etalase E-Commerce</p>
                    </div>
                </div>
                <span class="badge-channel web">WEB</span>
            </div>
            <div class="stock-card-body">
                <div class="stock-row">
                    <span class="text-muted">Alokasi Stok</span>
                    <span class="stock-num">640 Pcs</span>
                </div>
                <div class="stock-row">
                    <span class="text-muted">Kondisi</span>
                    <span class="stock-status aman">✓ Stok Aman</span>
                </div>
            </div>
        </div>

        <!-- Shopee Card (Oren) -->
        <div class="eure-stock-card border-shopee">
            <div class="stock-card-header">
                <div class="stock-title-wrap">
                    <div class="stock-icon-box shopee-bg">
                        <svg width="18" height="18" fill="none" stroke="var(--eure-channel-shopee)" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    </div>
                    <div>
                        <h4 class="stock-card-title">Shopee</h4>
                        <p class="stock-card-subtitle">Saluran Marketplace</p>
                    </div>
                </div>
                <span class="badge-channel shopee">SHOPEE</span>
            </div>
            <div class="stock-card-body">
                <div class="stock-row">
                    <span class="text-muted">Alokasi Stok</span>
                    <span class="stock-num">600 Pcs</span>
                </div>
                <div class="stock-row">
                    <span class="text-muted">Kondisi</span>
                    <span class="stock-status kritis">⚠️ 2 Produk Kritis</span>
                </div>
            </div>
        </div>

        <!-- WhatsApp Card (Hijau) -->
        <div class="eure-stock-card border-wa">
            <div class="stock-card-header">
                <div class="stock-title-wrap">
                    <div class="stock-icon-box wa-bg">
                        <svg width="18" height="18" fill="none" stroke="var(--eure-channel-wa)" stroke-width="2" viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                    </div>
                    <div>
                        <h4 class="stock-card-title">WhatsApp</h4>
                        <p class="stock-card-subtitle">Chat & Order Langsung</p>
                    </div>
                </div>
                <span class="badge-channel whatsapp">WHATSAPP</span>
            </div>
            <div class="stock-card-body">
                <div class="stock-row">
                    <span class="text-muted">Alokasi Stok</span>
                    <span class="stock-num">600 Pcs</span>
                </div>
                <div class="stock-row">
                    <span class="text-muted">Kondisi</span>
                    <span class="stock-status kritis">⚠️ 2 Produk Kritis</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Kategori Terlaris -->
    <div class="eure-card-section">
        <div class="eure-section-header">
            <div>
                <h3 class="eure-section-title">Kategori Terlaris</h3>
                <p class="eure-section-desc">Proporsi unit terjual berdasarkan lini koleksi pada {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}.</p>
            </div>
            <span class="eure-badge-pill">680 Pcs</span>
        </div>

        <div class="eure-category-body">
            <div class="eure-category-chart-wrap">
                <div class="eure-donut-mock">
                    <span class="donut-number">680</span>
                    <span class="donut-label">TOTAL PCS</span>
                </div>
            </div>

            <div class="eure-category-list">
                <div class="eure-cat-item">
                    <div class="cat-info">
                        <span class="cat-dot" style="background: var(--eure-ink);"></span>
                        <span class="cat-name">Hijab Paris</span>
                    </div>
                    <div class="cat-stats">
                        <span class="cat-qty">306 pcs</span>
                        <span class="cat-percent">45%</span>
                    </div>
                </div>

                <div class="eure-cat-item">
                    <div class="cat-info">
                        <span class="cat-dot" style="background: var(--eure-channel-wa);"></span>
                        <span class="cat-name">Mona Scarves Voal</span>
                    </div>
                    <div class="cat-stats">
                        <span class="cat-qty">204 pcs</span>
                        <span class="cat-percent">30%</span>
                    </div>
                </div>

                <div class="eure-cat-item">
                    <div class="cat-info">
                        <span class="cat-dot" style="background: rgba(30, 41, 59, 0.12);"></span>
                        <span class="cat-name">Luna Silk Square</span>
                    </div>
                    <div class="cat-stats">
                        <span class="cat-qty">170 pcs</span>
                        <span class="cat-percent">25%</span>
                    </div>
                </div>

                <div class="eure-cat-footer">
                    <span>Rata-rata Order Value (AOV)</span>
                    <span class="aov-val">Rp 162.500</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Transaksi Hari Ini -->
    <div class="eure-card-section">
        <div class="eure-table-header-wrap">
            <div>
                <h3 class="eure-section-title">Transaksi Hari Ini</h3>
                <p class="eure-section-desc">Daftar transaksi dari seluruh platform penjualan pada {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}.</p>
            </div>
            <div class="eure-table-tools">
                <div class="eure-search-box">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="searchTransaksi" placeholder="Cari transaksi...">
                </div>
                <a href="{{ route('owner.reports.daily-export', ['tanggal' => $selectedDate]) }}" class="owner-export-link">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                    Ekspor CSV
                </a>
            </div>
        </div>

        <!-- Tombol Filter Saluran dengan Warna Kustom Saat Ditekan -->
        <div class="eure-filter-tabs">
            <button type="button" class="eure-tab-btn active" data-saluran="semua" onclick="filterSaluran('semua', this)">Semua Platform (183)</button>
            <button type="button" class="eure-tab-btn" data-saluran="web" onclick="filterSaluran('web', this)">Web (42)</button>
            <button type="button" class="eure-tab-btn" data-saluran="shopee" onclick="filterSaluran('shopee', this)">Shopee (103)</button>
            <button type="button" class="eure-tab-btn" data-saluran="whatsapp" onclick="filterSaluran('whatsapp', this)">WhatsApp (38)</button>
        </div>

        <!-- Tabel Data -->
        <div class="eure-table-container">
            <table class="eure-table">
                <thead>
                    <tr>
                        <th>WAKTU</th>
                        <th>ID PESANAN</th>
                        <th>PLATFORM</th>
                        <th>NAMA PELANGGAN</th>
                        <th>PRODUK DIPESAN</th>
                        <th>METODE PEMBAYARAN</th>
                        <th>TOTAL BAYAR</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr data-saluran="shopee">
                        <td class="text-muted">14:32</td>
                        <td><strong class="code-text">#EUR-90214</strong></td>
                        <td><span class="badge-channel shopee">SHOPEE</span></td>
                        <td>Amanda Putri</td>
                        <td>2x eure Silk Blend Shirt – Ivory</td>
                        <td><span class="badge-payment">BCA Transfer</span></td>
                        <td class="fw-bold">Rp 896.000</td>
                        <td><span class="badge-status diproses">Diproses</span></td>
                    </tr>
                    <tr data-saluran="web">
                        <td class="text-muted">14:28</td>
                        <td><strong class="code-text">#EUR-90213</strong></td>
                        <td><span class="badge-channel web">WEB</span></td>
                        <td>Dimas Arya Pratama</td>
                        <td>1x eure Wide Pleated Trousers</td>
                        <td><span class="badge-payment">BCA Transfer</span></td>
                        <td class="fw-bold">Rp 425.000</td>
                        <td><span class="badge-status dikirim">Dikirim</span></td>
                    </tr>
                    <tr data-saluran="whatsapp">
                        <td class="text-muted">14:15</td>
                        <td><strong class="code-text">#EUR-90212</strong></td>
                        <td><span class="badge-channel whatsapp">WHATSAPP</span></td>
                        <td>Nabila Citra</td>
                        <td>1x eure Relaxed Knit Cardigan</td>
                        <td><span class="badge-payment qris">QRIS</span></td>
                        <td class="fw-bold">Rp 389.000</td>
                        <td><span class="badge-status dikirim">Dikirim</span></td>
                    </tr>
                    <tr data-saluran="whatsapp">
                        <td class="text-muted">14:02</td>
                        <td><strong class="code-text">#EUR-90211</strong></td>
                        <td><span class="badge-channel whatsapp">WHATSAPP</span></td>
                        <td>Rian Hidayat</td>
                        <td>1x eure Canvas Tote, 1x Socks</td>
                        <td><span class="badge-payment">BCA Transfer</span></td>
                        <td class="fw-bold">Rp 275.000</td>
                        <td><span class="badge-status dikirim">Dikirim</span></td>
                    </tr>
                    <tr data-saluran="shopee">
                        <td class="text-muted">13:54</td>
                        <td><strong class="code-text">#EUR-90210</strong></td>
                        <td><span class="badge-channel shopee">SHOPEE</span></td>
                        <td>Clarissa Aurelia</td>
                        <td>2x Linen Oversized Shirt</td>
                        <td><span class="badge-payment">BCA Transfer</span></td>
                        <td class="fw-bold">Rp 560.000</td>
                        <td><span class="badge-status diproses">Diproses</span></td>
                    </tr>
                    <tr data-saluran="web">
                        <td class="text-muted">13:41</td>
                        <td><strong class="code-text">#EUR-90209</strong></td>
                        <td><span class="badge-channel web">WEB</span></td>
                        <td>Bagus Wicaksono</td>
                        <td>1x eure Minimalist Blazer</td>
                        <td><span class="badge-payment qris">QRIS</span></td>
                        <td class="fw-bold">Rp 890.000</td>
                        <td><span class="badge-status dikirim">Dikirim</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    /* Styling Selaras & Proporsional dengan Font Plus Jakarta Sans */
    .eure-dashboard-wrap {
        display: flex;
        flex-direction: column;
        gap: 24px;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
    }

    .eure-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 24px 28px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
    }

    .eure-page-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--eure-ink);
        margin-bottom: 4px;
    }

    .eure-page-subtitle {
        font-size: 13.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .eure-date-dropdown-wrap {
        position: relative;
    }

    .eure-date-selector {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 14px;
        background: var(--eure-surface);
        border: 1.5px solid rgba(30, 41, 59, 0.12);
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--eure-ink);
        cursor: pointer;
        transition: all 0.15s ease;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.02);
    }

    .eure-date-selector:hover {
        border-color: var(--eure-channel-web);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .eure-date-display-text {
        white-space: nowrap;
        user-select: none;
    }

    .eure-hidden-date-picker {
        display: none;
    }

    .eure-cal-popover {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        z-index: 80;
        width: 304px;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.16);
        border-radius: 14px;
        padding: 14px;
        box-shadow: 0 18px 36px -12px rgba(15, 23, 42, 0.22);
    }

    .eure-cal-popover[hidden] {
        display: none;
    }

    .eure-cal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 12px;
    }

    .eure-cal-selects {
        display: flex;
        align-items: center;
        gap: 6px;
        flex: 1;
        justify-content: center;
    }

    .eure-cal-select {
        height: 32px;
        padding: 0 6px;
        border: 1px solid rgba(30, 41, 59, 0.18);
        border-radius: 8px;
        background: var(--eure-canvas);
        color: var(--eure-ink);
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
    }

    .eure-cal-nav {
        width: 30px;
        height: 30px;
        border: 1px solid rgba(30, 41, 59, 0.14);
        border-radius: 8px;
        background: var(--eure-surface);
        color: var(--eure-ink);
        font-size: 18px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .eure-cal-nav:hover {
        background: var(--eure-canvas);
        border-color: var(--eure-brand-navy);
    }

    .eure-cal-weekdays,
    .eure-cal-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
        text-align: center;
    }

    .eure-cal-weekdays {
        margin-bottom: 6px;
        font-size: 11px;
        font-weight: 700;
        color: color-mix(in srgb, var(--eure-ink) 60%, var(--eure-canvas));
    }

    .eure-cal-day {
        height: 34px;
        border: 1px solid transparent;
        border-radius: 8px;
        background: transparent;
        color: var(--eure-ink);
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.12s ease, color 0.12s ease;
    }

    .eure-cal-day:hover {
        background: var(--eure-canvas);
    }

    .eure-cal-day.is-outside {
        color: color-mix(in srgb, var(--eure-ink) 35%, var(--eure-canvas));
        font-weight: 400;
    }

    .eure-cal-day.is-today {
        border-color: var(--eure-brand-navy);
        color: var(--eure-brand-navy);
    }

    .eure-cal-day.is-selected {
        background: var(--eure-brand-navy);
        border-color: var(--eure-brand-navy);
        color: var(--eure-surface);
    }

    .eure-cal-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        border-top: 1px solid rgba(30, 41, 59, 0.10);
        margin-top: 12px;
        padding-top: 10px;
    }

    .eure-cal-today,
    .eure-cal-close {
        height: 30px;
        padding: 0 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .eure-cal-today {
        border: 1px solid var(--eure-brand-navy);
        background: var(--eure-brand-navy);
        color: var(--eure-surface);
    }

    .eure-cal-close {
        border: 1px solid rgba(30, 41, 59, 0.16);
        background: var(--eure-surface);
        color: var(--eure-ink);
    }

    @media (max-width: 640px) {
        .eure-cal-popover {
            left: 0;
            right: auto;
            width: min(304px, calc(100vw - 48px));
        }
    }

    /* Grid Statistik */
    .eure-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    @media (max-width: 1024px) {
        .eure-stats-grid {
            grid-template-columns: 1fr;
        }
    }

    .eure-stat-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 22px 24px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
    }

    .eure-stat-label {
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-bottom: 8px;
    }

    .eure-stat-head-icon {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .eure-stat-value {
        font-size: 26px;
        font-weight: 800;
        color: var(--eure-ink);
        margin-bottom: 8px;
    }

    .unit-text {
        font-size: 16px;
        font-weight: 600;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .eure-stat-trend {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
    }

    .eure-stat-trend.positive {
        color: var(--eure-channel-wa);
    }

    .eure-stat-trend .dot {
        width: 7px;
        height: 7px;
        background: var(--eure-channel-wa);
        border-radius: 50%;
    }

    .eure-stat-sub {
        font-size: 12.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-bottom: 12px;
    }

    .eure-stat-desc {
        font-size: 12.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .eure-stat-chips {
        display: flex;
        gap: 8px;
    }

    .eure-stat-chips .chip {
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 12px;
        color: var(--eure-ink);
    }

    /* Card Stok Platform */
    .eure-platform-stock-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    @media (max-width: 1024px) {
        .eure-platform-stock-grid {
            grid-template-columns: 1fr;
        }
    }

    .eure-stock-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
        border-top: 4px solid var(--eure-ink);
    }

    .eure-stock-card.border-web { border-top-color: var(--eure-channel-web); }
    .eure-stock-card.border-shopee { border-top-color: var(--eure-channel-shopee); }
    .eure-stock-card.border-wa { border-top-color: var(--eure-channel-wa); }

    .stock-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--eure-canvas);
    }

    .stock-title-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .stock-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stock-icon-box.web-bg { background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); }
    .stock-icon-box.shopee-bg { background: var(--eure-channel-shopee); }
    .stock-icon-box.wa-bg { background: var(--eure-channel-wa); }

    .stock-card-title {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--eure-ink);
    }

    .stock-card-subtitle {
        font-size: 12px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .stock-card-body {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .stock-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13.5px;
    }

    .stock-num {
        font-weight: 700;
        color: var(--eure-ink);
    }

    .stock-status.aman { color: var(--eure-channel-web); font-weight: 600; }
    .stock-status.kritis { color: var(--eure-status-critical); font-weight: 600; }

    /* Card Section */
    .eure-card-section {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
    }

    .eure-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .eure-section-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--eure-ink);
        margin-bottom: 2px;
    }

    .eure-section-desc {
        font-size: 13px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .eure-badge-pill { 
        background: var(--eure-canvas);
        color: var(--eure-ink);
        border: 1px solid rgba(30, 41, 59, 0.12);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12.5px;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
    }

    /* Kategori Terlaris Layout */
    .eure-category-body {
        display: flex;
        align-items: center;
        gap: 36px;
    }

    @media (max-width: 768px) {
        .eure-category-body { flex-direction: column; }
    }

    .eure-category-chart-wrap {
        display: flex;
        justify-content: center;
        align-items: center;
        flex: 0 0 180px;
    }

    .eure-donut-mock {
        width: 140px;
        height: 140px;
        border: 12px solid var(--eure-channel-wa);
        border-top-color: var(--eure-ink);
        border-left-color: rgba(30, 41, 59, 0.12);
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .donut-number {
        font-size: 20px;
        font-weight: 800;
        color: var(--eure-ink);
        line-height: 1.1;
    }

    .donut-label {
        font-size: 9.5px;
        font-weight: 700;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        letter-spacing: 0.05em;
    }

    .eure-category-list {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 12px;
        width: 100%;
    }

    .eure-cat-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        background: var(--eure-canvas);
        border: 1px solid var(--eure-canvas);
        border-radius: 10px;
    }

    .cat-info {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--eure-ink);
    }

    .cat-dot { width: 10px; height: 10px; border-radius: 50%; }

    .cat-stats { display: flex; gap: 14px; font-size: 13.5px; }
    .cat-qty { color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas)); }
    .cat-percent { font-weight: 700; color: var(--eure-ink); }

    .eure-cat-footer {
        display: flex;
        justify-content: space-between;
        padding-top: 8px;
        font-size: 13px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        border-top: 1px solid var(--eure-canvas);
        margin-top: 4px;
    }

    .aov-val { font-weight: 700; color: var(--eure-ink); }

    /* Tabel & Filter */
    .eure-table-header-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .eure-table-tools { display: flex; align-items: center; gap: 10px; }

    .eure-search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 10px;
        padding: 8px 12px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .eure-search-box input {
        border: none;
        background: transparent;
        outline: none;
        font-size: 13px;
        color: var(--eure-ink);
        width: 180px;
    }

    .eure-btn-export {
        display: flex;
        align-items: center;
        gap: 6px;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 600;
        color: var(--eure-ink);
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .eure-btn-export:hover { background: var(--eure-canvas); }

    .eure-filter-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
    }

    .eure-tab-btn {
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        padding: 7px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        cursor: pointer;
        transition: all 0.15s ease;
    }

    /* Warna Kustom Tombol Filter Saluran Saat Ditekan/Aktif */
    .eure-tab-btn.active[data-saluran="semua"] {
        background: var(--eure-ink); /* Navy */
        color: var(--eure-surface);
        border-color: var(--eure-ink);
    }
    .eure-tab-btn.active[data-saluran="web"] {
        background: var(--eure-channel-web); /* Biru Web */
        color: var(--eure-surface);
        border-color: var(--eure-channel-web);
    }
    .eure-tab-btn.active[data-saluran="shopee"] {
        background: var(--eure-channel-shopee); /* Oren Shopee */
        color: var(--eure-surface);
        border-color: var(--eure-channel-shopee);
    }
    .eure-tab-btn.active[data-saluran="whatsapp"] {
        background: var(--eure-channel-wa); /* Hijau WhatsApp */
        color: var(--eure-surface);
        border-color: var(--eure-channel-wa);
    }

    .eure-table-container { overflow-x: auto; }

    .eure-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }

    .eure-table th {
        background: var(--eure-canvas);
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        font-weight: 700;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 14px;
        border-bottom: 1px solid rgba(30, 41, 59, 0.12);
    }

    .eure-table td {
        padding: 14px;
        border-bottom: 1px solid var(--eure-canvas);
        color: var(--eure-ink);
        vertical-align: middle;
    }

    .eure-table tr:hover td { background: var(--eure-canvas); }

    .code-text { color: var(--eure-ink); font-weight: 700; }
    .fw-bold { font-weight: 700; color: var(--eure-ink); }
    .text-muted { color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas)); }

    /* Badge Saluran & Status */
    .badge-channel {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
    }

    .badge-channel.shopee { background: color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface)); color: var(--eure-channel-shopee); border: 1px solid var(--eure-channel-shopee); }
    .badge-channel.web { background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); color: var(--eure-channel-web); border: 1px solid color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); }
    .badge-channel.whatsapp { background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface)); color: var(--eure-channel-wa); border: 1px solid var(--eure-channel-wa); }

    .badge-payment {
        display: inline-block;
        padding: 4px 10px;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 6px;
        font-size: 12px;
        color: var(--eure-ink);
        font-weight: 500;
    }

    .badge-payment.qris { color: var(--eure-channel-web); background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); border-color: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); }

    .badge-status {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-status.diproses { background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); color: var(--eure-channel-web); border: 1px solid color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); }
    .badge-status.dikirim { background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface)); color: var(--eure-channel-wa); border: 1px solid var(--eure-channel-wa); }
</style>

<script>
    // Fungsi interaktif untuk tab filter saluran transaksi & perubahan warna dinamis
    function filterSaluran(saluran, btn) {
        document.querySelectorAll('.eure-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const rows = document.querySelectorAll('.eure-table tbody tr');
        rows.forEach(row => {
            if (saluran === 'semua' || row.getAttribute('data-saluran') === saluran) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Fitur pencarian instan pada tabel
    document.getElementById('searchTransaksi')?.addEventListener('input', function(e) {
        const keyword = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('.eure-table tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });

    // Kalender interaktif (Tanggal, Bulan, Tahun)
    (function () {
        const trigger = document.getElementById('ownerDateTrigger');
        const popover = document.getElementById('ownerCalendarPopover');
        const hiddenInput = document.getElementById('realDatePicker');
        const form = document.getElementById('dateFilterForm');
        const monthSelect = document.getElementById('calMonthSelect');
        const yearSelect = document.getElementById('calYearSelect');
        const prevBtn = document.getElementById('calPrevMonth');
        const nextBtn = document.getElementById('calNextMonth');
        const daysGrid = document.getElementById('calDaysGrid');
        const todayBtn = document.getElementById('calTodayBtn');
        const closeBtn = document.getElementById('calCloseBtn');
        if (!trigger || !popover || !hiddenInput || !form || !monthSelect || !yearSelect || !daysGrid) return;

        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const pad = (n) => String(n).padStart(2, '0');
        const toIso = (y, m, d) => `${y}-${pad(m + 1)}-${pad(d)}`;

        const now = new Date();
        const todayIso = toIso(now.getFullYear(), now.getMonth(), now.getDate());
        const selectedIso = hiddenInput.value || todayIso;
        const parsedParts = selectedIso.split('-').map(Number);
        let viewYear = parsedParts[0] || now.getFullYear();
        let viewMonth = (parsedParts[1] ? parsedParts[1] - 1 : now.getMonth());

        monthNames.forEach((name, idx) => {
            const opt = document.createElement('option');
            opt.value = String(idx);
            opt.textContent = name;
            monthSelect.appendChild(opt);
        });

        const minYear = Math.min(viewYear, now.getFullYear()) - 5;
        const maxYear = Math.max(viewYear, now.getFullYear()) + 5;
        for (let y = minYear; y <= maxYear; y++) {
            const opt = document.createElement('option');
            opt.value = String(y);
            opt.textContent = String(y);
            yearSelect.appendChild(opt);
        }

        function submitDate(iso) {
            hiddenInput.value = iso;
            form.submit();
        }

        function renderCalendar() {
            monthSelect.value = String(viewMonth);
            yearSelect.value = String(viewYear);
            daysGrid.innerHTML = '';

            const firstDay = new Date(viewYear, viewMonth, 1).getDay();
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
            const daysInPrev = new Date(viewYear, viewMonth, 0).getDate();

            const cells = [];
            for (let i = firstDay - 1; i >= 0; i--) {
                const prevDate = new Date(viewYear, viewMonth - 1, daysInPrev - i);
                cells.push({ date: prevDate, outside: true });
            }
            for (let d = 1; d <= daysInMonth; d++) {
                cells.push({ date: new Date(viewYear, viewMonth, d), outside: false });
            }
            const remaining = (7 - (cells.length % 7)) % 7;
            for (let d = 1; d <= remaining; d++) {
                cells.push({ date: new Date(viewYear, viewMonth + 1, d), outside: true });
            }

            cells.forEach(({ date, outside }) => {
                const iso = toIso(date.getFullYear(), date.getMonth(), date.getDate());
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'eure-cal-day';
                if (outside) btn.classList.add('is-outside');
                if (iso === todayIso) btn.classList.add('is-today');
                if (iso === selectedIso) btn.classList.add('is-selected');
                btn.textContent = String(date.getDate());
                btn.setAttribute('aria-label', `${date.getDate()} ${monthNames[date.getMonth()]} ${date.getFullYear()}`);
                btn.addEventListener('click', () => submitDate(iso));
                daysGrid.appendChild(btn);
            });
        }

        function openCal() {
            popover.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
            renderCalendar();
        }

        function closeCal() {
            popover.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
        }

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            if (popover.hidden) openCal();
            else closeCal();
        });

        popover.addEventListener('click', (e) => e.stopPropagation());

        prevBtn?.addEventListener('click', () => {
            viewMonth--;
            if (viewMonth < 0) {
                viewMonth = 11;
                viewYear--;
            }
            renderCalendar();
        });

        nextBtn?.addEventListener('click', () => {
            viewMonth++;
            if (viewMonth > 11) {
                viewMonth = 0;
                viewYear++;
            }
            renderCalendar();
        });

        monthSelect.addEventListener('change', () => {
            viewMonth = Number(monthSelect.value);
            renderCalendar();
        });

        yearSelect.addEventListener('change', () => {
            viewYear = Number(yearSelect.value);
            renderCalendar();
        });

        todayBtn?.addEventListener('click', () => submitDate(todayIso));
        closeBtn?.addEventListener('click', closeCal);

        document.addEventListener('click', (e) => {
            if (!popover.hidden && !popover.contains(e.target) && !trigger.contains(e.target)) {
                closeCal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !popover.hidden) {
                closeCal();
                trigger.focus();
            }
        });
    })();
</script>
@endsection

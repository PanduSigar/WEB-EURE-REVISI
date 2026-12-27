@extends('layouts.owner')

@section('content')
<style>
    .detail-wrap {
        max-width: 1380px;
        margin: 0 auto;
        padding-bottom: 50px;
        color: var(--eure-ink);
    }

    .detail-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--eure-ink);
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 14px;
        padding: 6px 10px;
        border-radius: 8px;
        transition: background-color 0.15s ease;
    }

    .detail-back-link:hover {
        background: rgba(30, 41, 59, 0.12);
    }

    .detail-header {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 18px;
        padding: 24px 28px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        margin-bottom: 22px;
    }

    .detail-header h1 {
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--eure-ink);
        margin: 0 0 6px;
    }

    .detail-header p {
        margin: 0;
        font-size: 13px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .detail-bento-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1.15fr;
        gap: 18px;
        margin-bottom: 22px;
    }

    @media (max-width: 1024px) {
        .detail-bento-grid {
            grid-template-columns: 1fr;
        }
    }

    .detail-left-cards {
        grid-column: span 2;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    @media (max-width: 1024px) {
        .detail-left-cards {
            grid-column: span 1;
        }
    }

    @media (max-width: 640px) {
        .detail-left-cards {
            grid-template-columns: 1fr;
        }
    }

    .detail-stat-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .detail-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .detail-stat-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .detail-stat-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--eure-ink);
    }

    .detail-stat-value {
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--eure-ink);
        line-height: 1.15;
    }

    .detail-stat-value span.unit {
        font-size: 14px;
        font-weight: 600;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .detail-category-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 22px 24px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .detail-category-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 16px;
    }

    .detail-category-header h2 {
        font-size: 17px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0;
    }

    .detail-category-header p {
        font-size: 12px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin: 4px 0 0;
    }

    .pcs-green-pill {
        background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        color: var(--eure-channel-wa);
        border: 1px solid color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .platform-mini-pills {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid var(--eure-canvas);
    }

    .platform-mini-pill {
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 7px;
        padding: 4px 9px;
        font-size: 11.5px;
        color: var(--eure-ink);
    }

    .platform-mini-pill strong {
        color: var(--eure-ink);
    }

    .platform-resume-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

    @media (max-width: 900px) {
        .platform-resume-grid {
            grid-template-columns: 1fr;
        }
    }

    .platform-resume-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .platform-resume-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -6px rgba(15, 23, 42, 0.08);
        border-color: rgba(30, 41, 59, 0.12);
    }

    .platform-resume-card__top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .platform-resume-card__title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14.5px;
        font-weight: 700;
        color: var(--eure-ink);
    }

    .platform-resume-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .platform-resume-icon--website { background: var(--eure-canvas); color: var(--eure-ink); }
    .platform-resume-icon--shopee { background: color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface)); color: var(--eure-channel-shopee); }
    .platform-resume-icon--whatsapp { background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface)); color: var(--eure-channel-wa); }

    .platform-resume-card__metrics {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        padding-top: 10px;
        border-top: 1px solid var(--eure-canvas);
    }

    .platform-resume-metric span {
        display: block;
        font-size: 11px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-bottom: 2px;
    }

    .platform-resume-metric strong {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--eure-ink);
    }

    .category-legend-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .category-legend-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 10px;
        border-radius: 9px;
        background: var(--eure-canvas);
        border: 1px solid var(--eure-canvas);
        font-size: 13px;
    }

    .category-legend-left {
        display: flex;
        align-items: center;
        gap: 9px;
        font-weight: 600;
        color: var(--eure-ink);
    }

    .category-legend-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .category-legend-right {
        display: flex;
        align-items: center;
        gap: 10px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .category-legend-right strong {
        color: var(--eure-ink);
    }

    .pro-table-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 18px;
        padding: 24px 28px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .pro-table-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .pro-table-header h2 {
        font-size: 18px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0;
    }

    .pro-table-header p {
        margin: 4px 0 0;
        font-size: 13px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .pro-table-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-box-wrap {
        position: relative;
        min-width: 240px;
    }

    .search-box-wrap svg {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .search-box-wrap input {
        width: 100%;
        padding: 9px 14px 9px 35px;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 10px;
        font-size: 13px;
        color: var(--eure-ink);
        outline: none;
    }

    .pro-export-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        padding: 9px 15px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        color: var(--eure-ink);
        text-decoration: none;
    }

    .pro-export-btn:hover {
        background: var(--eure-canvas);
        color: var(--eure-ink);
    }

    .pro-filter-pills {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        overflow-x: auto;
    }

    .pro-pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--eure-ink);
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        cursor: pointer;
        white-space: nowrap;
    }

    .pro-pill-btn.is-active {
        background: var(--eure-ink);
        color: var(--eure-surface);
        border-color: var(--eure-ink);
    }

    .custom-pro-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .custom-pro-table th {
        padding: 12px 16px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        background: var(--eure-canvas);
        border-bottom: 1px solid rgba(30, 41, 59, 0.12);
    }

    .custom-pro-table td {
        padding: 14px 16px;
        font-size: 13px;
        color: var(--eure-ink);
        border-bottom: 1px solid var(--eure-canvas);
        vertical-align: middle;
    }

    .custom-pro-table tr:hover td {
        background: var(--eure-canvas);
    }

    .badge-channel {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .badge-channel--website { background: var(--eure-canvas); color: var(--eure-ink); border: 1px solid rgba(30, 41, 59, 0.12); }
    .badge-channel--shopee { background: color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface)); color: var(--eure-channel-shopee); border: 1px solid var(--eure-channel-shopee); }
    .badge-channel--whatsapp { background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface)); color: var(--eure-channel-wa); border: 1px solid color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface)); }

    .badge-payment {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-channel-web);
        border: 1px solid color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
    }

    .badge-status {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
    }

    .badge-status--diproses { background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); color: var(--eure-channel-web); border: 1px solid color-mix(in srgb, var(--eure-channel-web) 28%, var(--eure-surface)); }
    .badge-status--dikirim { background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface)); color: var(--eure-channel-wa); border: 1px solid color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface)); }
    .badge-status--selesai { background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); color: var(--eure-channel-web); border: 1px solid var(--eure-channel-web); }
    .badge-status--menunggu_pembayaran { background: color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface)); color: var(--eure-channel-shopee); border: 1px solid var(--eure-channel-shopee); }
    .badge-status--dibatalkan { background: color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface)); color: var(--eure-channel-shopee); border: 1px solid var(--eure-channel-shopee); }
</style>

<div class="detail-wrap">
    <a href="/pemilik/laporan/bulanan" class="detail-back-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        <span>Kembali ke Laporan Bulanan</span>
    </a>

    <header class="admin-welcome" style="margin-bottom: 22px;">
        <div>
            <p class="admin-welcome__eyebrow">Detail Laporan</p>
            <h1>Laporan Bulan {{ $monthName }}</h1>
            <p>Ringkasan performa penjualan, total transaksi, dan analisis pendapatan untuk bulan {{ $monthName }} {{ $tahun }}.</p>
        </div>
        <a href="{{ route('owner.reports.print', ['bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank" rel="noopener" class="pro-export-btn owner-export-link">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 9V2h12v7"></path>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            <span>Cetak Laporan</span>
        </a>
    </header>

    <!-- Bento Grid: 4 Cards Left + Kategori Terlaris Right -->
    <section class="detail-bento-grid">
        <div class="detail-left-cards">
            <article class="detail-stat-card">
                <div class="detail-stat-top">
                    <span class="detail-stat-label">Total Pemasukan</span>
                    <div class="detail-stat-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                            <circle cx="12" cy="12" r="2.5"></circle>
                        </svg>
                    </div>
                </div>
                <div class="detail-stat-value">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
            </article>

            <article class="detail-stat-card">
                <div class="detail-stat-top">
                    <span class="detail-stat-label">Channel Terlaris</span>
                    <div class="detail-stat-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 9l1-4h16l1 4"></path>
                            <path d="M5 9v11h14V9"></path>
                            <path d="M9 20v-6h6v6"></path>
                        </svg>
                    </div>
                </div>
                <div class="detail-stat-value">{{ $topChannel }}</div>
            </article>

            <article class="detail-stat-card">
                <div>
                    <div class="detail-stat-top">
                        <span class="detail-stat-label">Total Transaksi</span>
                    </div>
                    <div class="detail-stat-value">{{ $totalOrders }} <span class="unit">Pesanan</span></div>
                    <div style="font-size: 12px; color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas)); margin-top: 6px;">
                        {{ $successfulOrders }} Pesanan Successful ({{ $failedOrders }} Menunggu / {{ $canceledOrders }} Dibatalkan)
                    </div>
                </div>
                <div class="platform-mini-pills">
                    @foreach($platformResumes as $pr)
                        <span class="platform-mini-pill">
                            {{ $pr->nama_platform === 'Website' ? 'Web' : ($pr->nama_platform === 'WhatsApp' ? 'WA' : $pr->nama_platform) }}: <strong>{{ $pr->total_pesanan }}</strong>
                        </span>
                    @endforeach
                </div>
            </article>

            <article class="detail-stat-card">
                <div class="detail-stat-top">
                    <span class="detail-stat-label">Total Hijab Terjual</span>
                    <div class="detail-stat-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </div>
                </div>
                <div class="detail-stat-value">{{ number_format($totalItemsSold, 0, ',', '.') }} <span class="unit">Pcs</span></div>
            </article>
        </div>

        <article class="detail-category-card">
            <div>
                <div class="detail-category-header">
                    <div>
                        <h2>Kategori Terlaris</h2>
                        <p>Proporsi unit terjual berdasarkan lini koleksi</p>
                    </div>
                    <span class="pcs-green-pill">{{ number_format($totalCatQty ?: $totalItemsSold, 0, ',', '.') }} Pcs</span>
                </div>

                <div class="category-legend-list">
                    @php
                        $catColors = ['var(--eure-channel-shopee)', 'var(--eure-channel-wa)', 'color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas))', 'var(--eure-channel-web)', 'var(--eure-channel-shopee)'];
                    @endphp
                    @forelse($categorySales as $idx => $cat)
                        @php
                            $color = $catColors[$idx % count($catColors)];
                            $percentage = $totalCatQty > 0 ? round(($cat->total / $totalCatQty) * 100) : 0;
                        @endphp
                        <div class="category-legend-item">
                            <div class="category-legend-left">
                                <span class="category-legend-dot" style="background-color: {{ $color }};"></span>
                                <span>{{ $cat->label }}</span>
                            </div>
                            <div class="category-legend-right">
                                <span>{{ $cat->total }} pcs</span>
                                <strong>{{ $percentage }}%</strong>
                            </div>
                        </div>
                    @empty
                        <div style="font-size: 13px; color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas)); text-align: center; padding: 20px;">
                            Belum ada data penjualan kategori.
                        </div>
                    @endforelse
                </div>
            </div>
        </article>
    </section>

    <!-- Resume Pesanan Per Platform (Web, Shopee, WhatsApp) -->
    <section class="platform-resume-grid" aria-label="Resume pesanan per platform">
        @foreach($platformResumes as $resume)
            @php $slug = strtolower($resume->nama_platform); @endphp
            <article class="platform-resume-card" data-quick-channel="{{ $slug }}">
                <div class="platform-resume-card__top">
                    <div class="platform-resume-card__title">
                        <div class="platform-resume-icon platform-resume-icon--{{ $slug }}">
                            @if($slug === 'shopee')
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 8h14l1 12H4L5 8Z"/><path d="M9 9V6.5a3 3 0 0 1 6 0V9"/></svg>
                            @elseif($slug === 'whatsapp')
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5.5h16v12H9l-5 3v-15Z"/></svg>
                            @else
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 0 0 0 18M12 3a14 14 0 0 1 0 18"/></svg>
                            @endif
                        </div>
                        <span>{{ $resume->nama_platform }}</span>
                    </div>
                    <span class="badge-channel badge-channel--{{ $slug }}">{{ $resume->total_pesanan }} Pesanan</span>
                </div>
                <div class="platform-resume-card__metrics">
                    <div class="platform-resume-metric">
                        <span>Pemasukan</span>
                        <strong>Rp {{ number_format($resume->total_pemasukan, 0, ',', '.') }}</strong>
                    </div>
                    <div class="platform-resume-metric">
                        <span>Sukses</span>
                        <strong>{{ $resume->pesanan_sukses }} Order</strong>
                    </div>
                    <div class="platform-resume-metric">
                        <span>Terjual</span>
                        <strong>{{ $resume->total_items }} Pcs</strong>
                    </div>
                </div>
            </article>
        @endforeach
    </section>

    <!-- Tabel Transaksi Bulanan -->
    <section class="pro-table-card" id="monthlyTransactionsSection">
        <div class="pro-table-header">
            <div>
                <h2>Transaksi {{ $monthName }} {{ $tahun }}</h2>
                <p>Daftar transaksi dari seluruh saluran terintegrasi.</p>
            </div>
            <div class="pro-table-actions">
                <div class="search-box-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="search" id="detailOrderSearch" placeholder="Cari transaksi..." autocomplete="off">
                </div>
                <a href="{{ route('owner.reports.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="pro-export-btn owner-export-link">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    <span>Ekspor CSV</span>
                </a>
            </div>
        </div>

        <div class="pro-filter-pills">
            <button type="button" class="pro-pill-btn is-active" data-channel-filter="all">
                Semua Saluran ({{ $totalOrders }})
            </button>
            @foreach($platformResumes as $plat)
                <button type="button" class="pro-pill-btn" data-channel-filter="{{ strtolower($plat->nama_platform) }}">
                    {{ $plat->nama_platform === 'Website' ? 'Web' : $plat->nama_platform }} ({{ $plat->total_pesanan }})
                </button>
            @endforeach
        </div>

        <div style="overflow-x: auto;">
            <table class="custom-pro-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pesanan ID</th>
                        <th>Saluran</th>
                        <th>Nama Pelanggan</th>
                        <th>Produk Dipesan</th>
                        <th>Metode Pembayaran</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $order)
                        @php
                            $channelName = $order->platform?->nama_platform ?? 'Website';
                            $channelSlug = strtolower(trim($channelName));
                            $statusSlug = strtolower(trim($order->status_pesanan));
                            $customerName = $order->pelanggan?->nama ?? $order->nama_penerima ?? 'Tamu';
                            $productSummary = $order->detailPesanan->map(fn($d) => $d->jumlah . 'x ' . ($d->produk?->nama_produk ?? 'Produk'))->implode(', ');
                            $paymentMethod = $order->pembayaran?->metode_pembayaran ?? 'BCA Transfer';
                            $searchBlob = strtolower(implode(' ', [
                                $order->kode_pesanan,
                                $channelName,
                                $customerName,
                                $productSummary,
                                $paymentMethod,
                                $order->status_pesanan
                            ]));
                        @endphp
                        <tr class="order-row" data-channel="{{ $channelSlug }}" data-search="{{ $searchBlob }}">
                            <td style="color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                                {{ $order->created_at ? $order->created_at->format('d/m H:i') : $order->tanggal }}
                            </td>
                            <td><strong>{{ $order->kode_pesanan }}</strong></td>
                            <td>
                                @if($channelSlug === 'shopee')
                                    <span class="badge-channel badge-channel--shopee">Shopee</span>
                                @elseif($channelSlug === 'whatsapp')
                                    <span class="badge-channel badge-channel--whatsapp">WhatsApp</span>
                                @else
                                    <span class="badge-channel badge-channel--website">Web</span>
                                @endif
                            </td>
                            <td style="font-weight: 600;">{{ $customerName }}</td>
                            <td>{{ $productSummary ?: '—' }}</td>
                            <td>
                                <span class="badge-payment">{{ $paymentMethod }}</span>
                            </td>
                            <td><strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge-status badge-status--{{ $statusSlug }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status_pesanan)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 36px; color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                                Belum ada transaksi pada bulan ini.
                            </td>
                        </tr>
                    @endforelse
                    <tr id="detailEmptySearchRow" style="display: none;">
                        <td colspan="8" style="text-align: center; padding: 36px; color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                            Tidak ada transaksi yang cocok dengan filter atau kata kunci.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('detailOrderSearch');
        const channelButtons = document.querySelectorAll('[data-channel-filter]');
        const quickChannelCards = document.querySelectorAll('[data-quick-channel]');
        const rows = document.querySelectorAll('.order-row');
        const emptyRow = document.getElementById('detailEmptySearchRow');

        let activeChannel = 'all';

        function applyFilters() {
            const query = (searchInput?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            rows.forEach(row => {
                const rowChannel = row.getAttribute('data-channel');
                const rowSearch = row.getAttribute('data-search') || '';

                const matchesChannel = (activeChannel === 'all') || (rowChannel === activeChannel);
                const matchesQuery = (!query) || (rowSearch.includes(query));

                if (matchesChannel && matchesQuery) {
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

        function setChannelFilter(channel) {
            activeChannel = channel;
            channelButtons.forEach(b => {
                b.classList.toggle('is-active', b.getAttribute('data-channel-filter') === channel);
            });
            applyFilters();
        }

        channelButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                setChannelFilter(this.getAttribute('data-channel-filter'));
            });
        });

        quickChannelCards.forEach(card => {
            card.addEventListener('click', function () {
                const target = this.getAttribute('data-quick-channel');
                setChannelFilter(activeChannel === target ? 'all' : target);
                document.getElementById('monthlyTransactionsSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        searchInput?.addEventListener('input', applyFilters);
    });
</script>
@endsection

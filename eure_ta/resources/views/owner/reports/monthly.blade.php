@extends('layouts.owner')

@section('content')
@php
    $monthOnlyLabel = $selectedDate->translatedFormat('F');
    $yMax = max(100000, (float) $maxComparisonRevenue);
    $ySteps = [
        $yMax,
        $yMax * 0.75,
        $yMax * 0.5,
        $yMax * 0.25,
        0,
    ];
@endphp

<div class="owner-rep-inner">
    {{-- Header Card --}}
    <header class="owner-rep-header">
        <div>
            <h1>Laporan Penjualan Bulanan</h1>
            <p>Pantau ringkasan pendapatan, total produk terjual, dan tren penjualan selama bulan ini.</p>
        </div>
        <form method="GET" action="{{ route('owner.reports.monthly') }}" id="ownerMonthFilterForm" class="owner-rep-month-wrap">
            <input type="hidden" id="ownerMonthHidden" name="bulan" value="{{ $selectedMonth }}">
            <button
                type="button"
                id="ownerMonthTrigger"
                class="owner-rep-month-btn"
                aria-expanded="false"
                aria-controls="ownerMonthPopover"
                aria-haspopup="dialog"
            >
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
                <span>{{ $monthOnlyLabel }} {{ $selectedDate->year }}</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m6 9 6 6 6-6"/>
                </svg>
            </button>

            <div id="ownerMonthPopover" class="owner-mp-popover" role="dialog" aria-label="Pilih bulan dan tahun" hidden>
                <div class="owner-mp-head">
                    <button type="button" id="mpPrevYear" class="owner-mp-nav" aria-label="Tahun sebelumnya">&lsaquo;</button>
                    <select id="mpYearSelect" class="owner-mp-year" aria-label="Pilih tahun"></select>
                    <button type="button" id="mpNextYear" class="owner-mp-nav" aria-label="Tahun berikutnya">&rsaquo;</button>
                </div>
                <div id="mpMonthsGrid" class="owner-mp-grid"></div>
                <div class="owner-mp-footer">
                    <button type="button" id="mpCurrentBtn" class="owner-mp-current">Bulan Ini</button>
                    <button type="button" id="mpCloseBtn" class="owner-mp-close">Tutup</button>
                </div>
            </div>
        </form>
    </header>

    {{-- 2 KPI Cards --}}
    <section class="owner-rep-kpis" aria-label="Ringkasan omzet bulanan">
        <article class="owner-rep-kpi">
            <div>
                <div class="owner-rep-kpi__label">Rata-rata Omzet Bulanan</div>
                <div class="owner-rep-kpi__val">
                    Rp {{ number_format($averageMonthlyRevenue, 0, ',', '.') }}
                    <span class="owner-rep-kpi__suffix">/ Bulan</span>
                </div>
            </div>
            <span class="owner-rep-kpi__icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="2" y="6" width="20" height="12" rx="2"/>
                    <circle cx="12" cy="12" r="2.5"/>
                </svg>
            </span>
        </article>

        <article class="owner-rep-kpi">
            <div>
                <div class="owner-rep-kpi__label">Channel Terlaris</div>
                <div class="owner-rep-kpi__val">{{ $topChannelLabel }}</div>
            </div>
            <span class="owner-rep-kpi__icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 9l1-4h16l1 4M5 9v11h14V9M9 20v-6h6v6"/>
                </svg>
            </span>
        </article>
    </section>

    {{-- Bar Chart Komparasi Pemasukan Per Bulan --}}
    <section class="owner-rep-card">
        <div class="owner-rep-card-head">
            <h2>Komparasi Pemasukan Per Bulan</h2>
            <span class="owner-rep-legend">
                <span class="owner-rep-legend__dot" aria-hidden="true"></span>
                Pemasukan Bulanan
            </span>
        </div>

        <div class="owner-rep-chart-scroll">
            <div class="owner-rep-chart" role="img" aria-label="Grafik komparasi pemasukan 12 bulan terakhir">
                <div class="owner-rep-yaxis" aria-hidden="true">
                    @foreach ($ySteps as $stepVal)
                        <span>Rp {{ number_format((int) round($stepVal), 0, ',', '.') }}</span>
                    @endforeach
                </div>
                <div class="owner-rep-plot">
                    <div class="owner-rep-gridlines" aria-hidden="true">
                        @foreach ($ySteps as $unused)
                            <div class="owner-rep-gridline"></div>
                        @endforeach
                    </div>
                    <div class="owner-rep-cols">
                        @foreach ($comparisonData as $point)
                            @php
                                $barHeight = $point->omzet > 0
                                    ? max(4, (int) round(($point->omzet / $yMax) * 100))
                                    : 1;
                            @endphp
                            <div class="owner-rep-col" title="{{ $point->label }}: Rp {{ number_format($point->omzet, 0, ',', '.') }}">
                                <div class="owner-rep-track">
                                    <span class="owner-rep-bar" style="height: {{ $barHeight }}%;"></span>
                                </div>
                                <span class="owner-rep-xlabel">{{ $point->label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Rekapan Laporan Bulanan --}}
    <section class="owner-rep-card owner-rep-card--table">
        <div class="owner-rep-card-head owner-rep-card-head--pad">
            <div>
                <h2>Rekapan Laporan Bulanan</h2>
                <p>Laporan Bulanan Penjualan Eure</p>
            </div>
            <a href="{{ route('owner.reports.export') }}" class="owner-export-link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>
                </svg>
                Ekspor CSV
            </a>
        </div>

        <div class="owner-rep-scroll">
            <table class="owner-rep-table">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Total Pemasukan</th>
                        <th>Tanggal Simpan</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        @php
                            $savedAtLabel = !empty($report->last_saved_at)
                                ? \Carbon\Carbon::parse($report->last_saved_at)->locale('id')->translatedFormat('d M Y · H:i') . ' WIB'
                                : '-';
                        @endphp
                        <tr>
                            <td>
                                <span class="owner-rep-period">
                                    <span class="owner-rep-folder" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/>
                                        </svg>
                                    </span>
                                    {{ $report->periode_label }}
                                </span>
                            </td>
                            <td class="owner-rep-omzet">
                                Rp {{ number_format((float) $report->omzet, 0, ',', '.') }}
                            </td>
                            <td class="owner-rep-saved">{{ $savedAtLabel }}</td>
                            <td style="text-align:center;">
                                <div class="owner-rep-actions">
                                    <a href="{{ route('owner.reports.detail', ['bulan' => $report->bulan, 'tahun' => $report->tahun]) }}" class="owner-rep-detail-btn">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        Lihat Detail
                                    </a>
                                    <a href="{{ route('owner.reports.print', ['bulan' => $report->bulan, 'tahun' => $report->tahun]) }}" target="_blank" rel="noopener" class="owner-rep-print-btn" aria-label="Cetak laporan {{ $report->periode_label }}" title="Cetak">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                                            <rect x="6" y="14" width="12" height="8"/>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="owner-rep-empty">Belum ada rekap transaksi bulanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<style>
    .owner-rep-inner {
        display: flex;
        flex-direction: column;
        gap: 20px;
        max-width: 1280px;
        margin: 0 auto;
        padding-bottom: 32px;
    }

    .owner-rep-header {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 14px;
        padding: 24px 28px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.04);
    }

    .owner-rep-header h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: var(--eure-ink);
    }

    .owner-rep-header p {
        margin: 5px 0 0;
        font-size: 13.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .owner-rep-month-wrap {
        position: relative;
        margin: 0;
    }

    .owner-rep-month-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 10px;
        border: 1px solid rgba(30, 41, 59, 0.18);
        background: var(--eure-canvas);
        color: var(--eure-ink);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .owner-rep-month-btn:hover {
        border-color: var(--eure-brand-navy);
    }

    .owner-mp-popover {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        z-index: 80;
        width: 280px;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.16);
        border-radius: 14px;
        padding: 14px;
        box-shadow: 0 18px 36px -12px rgba(15, 23, 42, 0.22);
    }

    .owner-mp-popover[hidden] {
        display: none;
    }

    .owner-mp-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 12px;
    }

    .owner-mp-nav {
        width: 32px;
        height: 32px;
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

    .owner-mp-nav:hover {
        background: var(--eure-canvas);
        border-color: var(--eure-brand-navy);
    }

    .owner-mp-year {
        height: 32px;
        padding: 0 10px;
        border: 1px solid rgba(30, 41, 59, 0.18);
        border-radius: 8px;
        background: var(--eure-canvas);
        color: var(--eure-ink);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .owner-mp-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
    }

    .owner-mp-month {
        height: 36px;
        border: 1px solid transparent;
        border-radius: 8px;
        background: transparent;
        color: var(--eure-ink);
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.12s ease, color 0.12s ease;
    }

    .owner-mp-month:hover {
        background: var(--eure-canvas);
    }

    .owner-mp-month.is-current {
        border-color: var(--eure-brand-navy);
        color: var(--eure-brand-navy);
    }

    .owner-mp-month.is-selected {
        background: var(--eure-brand-navy);
        border-color: var(--eure-brand-navy);
        color: var(--eure-surface);
    }

    .owner-mp-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        border-top: 1px solid rgba(30, 41, 59, 0.10);
        margin-top: 12px;
        padding-top: 10px;
    }

    .owner-mp-current,
    .owner-mp-close {
        height: 30px;
        padding: 0 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .owner-mp-current {
        border: 1px solid var(--eure-brand-navy);
        background: var(--eure-brand-navy);
        color: var(--eure-surface);
    }

    .owner-mp-close {
        border: 1px solid rgba(30, 41, 59, 0.16);
        background: var(--eure-surface);
        color: var(--eure-ink);
    }

    @media (max-width: 640px) {
        .owner-mp-popover {
            left: 0;
            right: auto;
            width: min(280px, calc(100vw - 48px));
        }
    }

    /* 2 KPI Cards */
    .owner-rep-kpis {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .owner-rep-kpi {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 14px;
        padding: 22px 24px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.04);
    }

    .owner-rep-kpi__label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-bottom: 10px;
    }

    .owner-rep-kpi__val {
        font-size: 24px;
        line-height: 1.2;
        font-weight: 700;
        color: var(--eure-ink);
        font-variant-numeric: tabular-nums;
    }

    .owner-rep-kpi__suffix {
        font-size: 13px;
        font-weight: 500;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .owner-rep-kpi__icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: var(--eure-canvas);
        color: var(--eure-ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Card */
    .owner-rep-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 14px;
        padding: 22px 24px;
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.04);
    }

    .owner-rep-card--table {
        padding: 0;
        overflow: hidden;
    }

    .owner-rep-card-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
    }

    .owner-rep-card-head--pad {
        padding: 20px 24px 16px;
        margin-bottom: 0;
        border-bottom: 1px solid rgba(30, 41, 59, 0.10);
    }

    .owner-rep-card-head h2 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: var(--eure-ink);
    }

    .owner-rep-card-head p {
        margin: 3px 0 0;
        font-size: 12.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .owner-rep-legend {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        font-weight: 600;
        color: var(--eure-ink);
    }

    .owner-rep-legend__dot {
        width: 9px;
        height: 9px;
        border-radius: 2px;
        background: #047857;
    }

    /* Bar Chart */
    .owner-rep-chart-scroll {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .owner-rep-chart {
        min-width: 600px;
        height: 260px;
        display: flex;
        gap: 14px;
        padding-top: 8px;
    }

    .owner-rep-yaxis {
        width: 94px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding-bottom: 28px;
        font-size: 11px;
        color: color-mix(in srgb, var(--eure-ink) 62%, var(--eure-canvas));
        text-align: right;
        flex-shrink: 0;
        font-variant-numeric: tabular-nums;
    }

    .owner-rep-plot {
        position: relative;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .owner-rep-gridlines {
        position: absolute;
        inset: 0 0 28px 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        pointer-events: none;
    }

    .owner-rep-gridline {
        height: 1px;
        background: rgba(30, 41, 59, 0.10);
        width: 100%;
    }

    .owner-rep-cols {
        position: relative;
        z-index: 1;
        flex: 1;
        display: grid;
        grid-template-columns: repeat(12, minmax(36px, 1fr));
        gap: 8px;
        align-items: end;
    }

    .owner-rep-col {
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
    }

    .owner-rep-track {
        width: 100%;
        flex: 1;
        display: flex;
        align-items: flex-end;
        justify-content: center;
    }

    .owner-rep-bar {
        width: 18px;
        max-width: 65%;
        border-radius: 3px 3px 0 0;
        background: #047857;
        min-height: 2px;
        transition: opacity 0.15s ease;
    }

    .owner-rep-col:hover .owner-rep-bar {
        opacity: 0.82;
    }

    .owner-rep-xlabel {
        height: 28px;
        display: flex;
        align-items: center;
        font-size: 11px;
        font-weight: 600;
        color: var(--eure-ink);
        white-space: nowrap;
    }

    /* Table */
    .owner-rep-scroll {
        overflow-x: auto;
    }

    .owner-rep-table {
        width: 100%;
        min-width: 640px;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    .owner-rep-table thead th {
        padding: 13px 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        text-align: left;
        white-space: nowrap;
    }

    .owner-rep-table tbody td {
        padding: 15px 20px;
        border-bottom: 1px solid rgba(30, 41, 59, 0.08);
        vertical-align: middle;
        color: var(--eure-ink);
    }

    .owner-rep-table tbody tr:last-child td {
        border-bottom: none;
    }

    .owner-rep-period {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        color: var(--eure-ink);
    }

    .owner-rep-folder {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: var(--eure-canvas);
        color: var(--eure-ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .owner-rep-omzet {
        font-weight: 700;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .owner-rep-saved {
        font-size: 12.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        white-space: nowrap;
    }

    .owner-rep-actions {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .owner-rep-detail-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border: 1px solid rgba(30, 41, 59, 0.18);
        border-radius: 8px;
        background: var(--eure-surface);
        color: var(--eure-ink);
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .owner-rep-detail-btn:hover {
        background: var(--eure-canvas);
        border-color: var(--eure-brand-navy);
    }

    .owner-rep-print-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(30, 41, 59, 0.18);
        border-radius: 8px;
        background: var(--eure-surface);
        color: var(--eure-ink);
        text-decoration: none;
    }

    .owner-rep-print-btn:hover {
        background: var(--eure-canvas);
        border-color: var(--eure-brand-navy);
    }

    .owner-rep-empty {
        text-align: center;
        padding: 36px 20px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    @media (max-width: 768px) {
        .owner-rep-kpis {
            grid-template-columns: 1fr;
        }
        .owner-rep-header,
        .owner-rep-card {
            padding: 18px;
        }
        .owner-rep-card--table {
            padding: 0;
        }
    }
</style>

<script>
    (function () {
        const trigger = document.getElementById('ownerMonthTrigger');
        const popover = document.getElementById('ownerMonthPopover');
        const hiddenInput = document.getElementById('ownerMonthHidden');
        const form = document.getElementById('ownerMonthFilterForm');
        const yearSelect = document.getElementById('mpYearSelect');
        const prevBtn = document.getElementById('mpPrevYear');
        const nextBtn = document.getElementById('mpNextYear');
        const monthsGrid = document.getElementById('mpMonthsGrid');
        const currentBtn = document.getElementById('mpCurrentBtn');
        const closeBtn = document.getElementById('mpCloseBtn');
        if (!trigger || !popover || !hiddenInput || !form || !yearSelect || !monthsGrid) return;

        const monthLabels = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];
        const pad = (n) => String(n).padStart(2, '0');
        const now = new Date();
        const currentYm = `${now.getFullYear()}-${pad(now.getMonth() + 1)}`;
        const selectedYm = hiddenInput.value || currentYm;
        const parts = selectedYm.split('-').map(Number);
        let viewYear = parts[0] || now.getFullYear();

        const minYear = Math.min(viewYear, now.getFullYear()) - 5;
        const maxYear = Math.max(viewYear, now.getFullYear()) + 5;
        for (let y = minYear; y <= maxYear; y++) {
            const opt = document.createElement('option');
            opt.value = String(y);
            opt.textContent = String(y);
            yearSelect.appendChild(opt);
        }

        function submitMonth(ym) {
            hiddenInput.value = ym;
            form.submit();
        }

        function renderMonths() {
            yearSelect.value = String(viewYear);
            monthsGrid.innerHTML = '';

            monthLabels.forEach((label, idx) => {
                const ym = `${viewYear}-${pad(idx + 1)}`;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'owner-mp-month';
                if (ym === currentYm) btn.classList.add('is-current');
                if (ym === selectedYm) btn.classList.add('is-selected');
                btn.textContent = label;
                btn.setAttribute('aria-label', `${label} ${viewYear}`);
                btn.addEventListener('click', () => submitMonth(ym));
                monthsGrid.appendChild(btn);
            });
        }

        function openPopover() {
            popover.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
            renderMonths();
        }

        function closePopover() {
            popover.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
        }

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            if (popover.hidden) openPopover();
            else closePopover();
        });

        popover.addEventListener('click', (e) => e.stopPropagation());

        prevBtn?.addEventListener('click', () => {
            viewYear = Math.max(minYear, viewYear - 1);
            renderMonths();
        });

        nextBtn?.addEventListener('click', () => {
            viewYear = Math.min(maxYear, viewYear + 1);
            renderMonths();
        });

        yearSelect.addEventListener('change', () => {
            viewYear = Number(yearSelect.value);
            renderMonths();
        });

        currentBtn?.addEventListener('click', () => submitMonth(currentYm));
        closeBtn?.addEventListener('click', closePopover);

        document.addEventListener('click', (e) => {
            if (!popover.hidden && !popover.contains(e.target) && !trigger.contains(e.target)) {
                closePopover();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !popover.hidden) {
                closePopover();
                trigger.focus();
            }
        });
    })();
</script>
@endsection

@extends('layouts.admin')

@section('content')
@php
    $customerList = $customers ?? $pelanggans ?? $pelanggan ?? collect();

    $totalPelanggan = $customerList->count();
    $aktifCount = $customerList->filter(function ($item) {
        $raw = strtolower(trim((string) ($item->status ?? $item->status_akun ?? ($item->is_active ?? 'aktif'))));
        return in_array($raw, ['aktif', 'active', '1', 'true', '']);
    })->count();
    $nonaktifCount = $totalPelanggan - $aktifCount;
@endphp

<style>
    .cust-wrap {
        max-width: 1380px;
        margin: 0 auto;
        padding-bottom: 50px;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
        color: var(--eure-ink);
    }

    .cust-wrap * {
        box-sizing: border-box;
    }

    /* Alert Messages */
    .cust-alert {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 18px;
    }
    .cust-alert--success {
        background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        border: 1px solid color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        color: var(--eure-channel-wa);
    }
    .cust-alert--error {
        background: var(--eure-channel-shopee);
        border: 1px solid var(--eure-channel-shopee);
        color: var(--eure-channel-shopee);
    }

    /* 1. Header Card */
    .cust-header {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 24px 28px;
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.03);
        margin-bottom: 20px;
    }

    .cust-header h1 {
        font-size: clamp(20px, 2.2vw, 24px);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--eure-ink);
        margin: 0 0 6px;
        line-height: 1.25;
    }

    .cust-header p {
        font-size: 14px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin: 0;
        line-height: 1.5;
    }

    /* 2. 3 KPI Summary Cards */
    .cust-kpi-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    @media (max-width: 768px) {
        .cust-kpi-grid {
            grid-template-columns: 1fr;
        }
    }

    .cust-kpi-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        box-shadow: 0 1px 2px rgba(30, 41, 59, 0.03);
        transition: all 0.18s ease;
    }

    .cust-kpi-card:hover {
        border-color: rgba(30, 41, 59, 0.12);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -6px rgba(30, 41, 59, 0.06);
    }

    .cust-kpi-label {
        font-size: 12.5px;
        font-weight: 600;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-bottom: 8px;
    }

    .cust-kpi-value {
        font-size: 26px;
        font-weight: 800;
        line-height: 1;
        font-variant-numeric: tabular-nums;
    }

    .cust-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* 3. Main Table Card */
    .cust-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.03);
        overflow: hidden;
    }

    .cust-toolbar {
        padding: 18px 24px;
        border-bottom: 1px solid var(--eure-canvas);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .cust-filter-pills {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .cust-pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border-radius: 999px;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--eure-ink);
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .cust-pill-btn:hover {
        background: var(--eure-canvas);
        color: var(--eure-ink);
    }

    .cust-pill-btn.is-active {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-channel-web);
        border-color: var(--eure-channel-web);
        box-shadow: 0 0 0 2px rgba(30, 41, 59, 0.1);
    }

    .cust-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .cust-search-wrap {
        position: relative;
        min-width: 270px;
    }

    .cust-search-wrap svg {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        pointer-events: none;
    }

    .cust-search-wrap input {
        width: 100%;
        height: 38px;
        padding: 0 14px 0 36px;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 10px;
        font-family: inherit;
        font-size: 12.5px;
        color: var(--eure-ink);
        outline: none;
        transition: all 0.15s ease;
    }

    .cust-search-wrap input::placeholder {
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .cust-search-wrap input:focus {
        background: var(--eure-surface);
        border-color: var(--eure-channel-web);
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.08);
    }

    .cust-table-scroll {
        overflow-x: auto;
    }

    .cust-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .cust-table th {
        padding: 13px 22px;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        background: var(--eure-canvas);
        border-bottom: 1px solid rgba(30, 41, 59, 0.12);
        white-space: nowrap;
    }

    .cust-table td {
        padding: 16px 22px;
        font-size: 13px;
        color: var(--eure-ink);
        border-bottom: 1px solid var(--eure-canvas);
        vertical-align: middle;
    }

    .cust-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .cust-table tbody tr:hover td {
        background: var(--eure-canvas);
    }

    /* Customer Profile Cell */
    .cust-user-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .cust-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-channel-web);
        border: 1px solid color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        font-size: 13.5px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        text-transform: uppercase;
    }

    .cust-name {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--eure-ink);
        line-height: 1.3;
    }

    .cust-meta {
        font-size: 11.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-top: 2px;
    }

    .cust-email {
        font-size: 13px;
        font-weight: 600;
        color: var(--eure-ink);
    }

    .cust-phone {
        font-size: 12px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-top: 2px;
    }

    .cust-address {
        font-size: 12.5px;
        color: var(--eure-ink);
        max-width: 280px;
        line-height: 1.45;
    }

    /* Status Badges */
    .cust-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4.5px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .cust-badge--aktif {
        background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        color: var(--eure-channel-wa);
        border: 1px solid color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
    }

    .cust-badge--nonaktif {
        background: color-mix(in srgb, var(--eure-channel-shopee) 10%, var(--eure-surface));
        color: var(--eure-channel-shopee);
        border: 1px solid color-mix(in srgb, var(--eure-channel-shopee) 28%, var(--eure-surface));
    }

    /* Action Column: Detail Button + Toggle Switch */
    .cust-action-group {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }

    .cust-btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6.5px 14px;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 10px;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--eure-channel-web);
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }

    .cust-btn-detail:hover {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        border-color: color-mix(in srgb, var(--eure-channel-web) 28%, var(--eure-surface));
        color: var(--eure-brand-navy);
    }

    .cust-switch {
        position: relative;
        width: 44px;
        height: 24px;
        border-radius: 999px;
        border: none;
        background: rgba(30, 41, 59, 0.12);
        padding: 2px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        transition: background-color 0.2s ease;
        flex-shrink: 0;
    }

    .cust-switch.is-on {
        background: var(--eure-channel-wa);
    }

    .cust-switch-knob {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: var(--eure-surface);
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.2);
        transform: translateX(0);
        transition: transform 0.2s ease;
    }

    .cust-switch.is-on .cust-switch-knob {
        transform: translateX(20px);
    }

    /* Detail Modal */
    .cust-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(30, 41, 59, 0.45);
        backdrop-filter: blur(2px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        z-index: 60;
    }

    .cust-modal-backdrop.is-open {
        display: flex;
    }

    .cust-modal {
        width: 100%;
        max-width: 460px;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 20px;
        padding: 26px 28px;
        box-shadow: 0 24px 48px -12px rgba(30, 41, 59, 0.22);
    }

    .cust-modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .cust-modal-title-group {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .cust-modal-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: var(--eure-channel-web);
        color: var(--eure-channel-web);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .cust-modal-head h3 {
        font-size: 16px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0;
    }

    .cust-modal-close {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: none;
        background: transparent;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        font-size: 19px;
        line-height: 1;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s ease;
    }

    .cust-modal-close:hover {
        background: var(--eure-canvas);
        color: var(--eure-ink);
    }

    .cust-detail-list {
        display: flex;
        flex-direction: column;
    }

    .cust-detail-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        padding: 13.5px 0;
        border-bottom: 1px solid var(--eure-canvas);
        font-size: 13px;
    }

    .cust-detail-label {
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        font-weight: 500;
        white-space: nowrap;
    }

    .cust-detail-val {
        color: var(--eure-ink);
        font-weight: 600;
        text-align: right;
        word-break: break-word;
    }

    .cust-modal-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 22px;
    }

    .cust-btn-close-modal {
        background: var(--eure-brand-navy);
        color: var(--eure-surface);
        border: none;
        border-radius: 10px;
        padding: 10px 22px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .cust-btn-close-modal:hover {
        background: var(--eure-channel-web);
    }
</style>

<div class="cust-wrap">
    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="cust-alert cust-alert--success">
            <span>✓ {{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    @if(session('error'))
        <div class="cust-alert cust-alert--error">
            <span>⚠ {{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    {{-- 1. Header Card --}}
    <header class="cust-header">
        <h1>Manajemen Pelanggan</h1>
        <p>Pantau akun pembeli terdaftar, detail kontak, dan kelola status akses pelanggan Eure.</p>
    </header>

    {{-- 2. 3 Kartu Statistik Pelanggan --}}
    <section class="cust-kpi-grid" aria-label="Ringkasan status pelanggan">
        <div class="cust-kpi-card">
            <div>
                <div class="cust-kpi-label">Total Pelanggan</div>
                <div class="cust-kpi-value" style="color: var(--eure-ink);">{{ $totalPelanggan }}</div>
            </div>
            <div class="cust-kpi-icon" style="background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface)); color: var(--eure-channel-web);">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
        </div>

        <div class="cust-kpi-card">
            <div>
                <div class="cust-kpi-label">Status Aktif</div>
                <div class="cust-kpi-value" style="color: var(--eure-channel-wa);">{{ $aktifCount }}</div>
            </div>
            <div class="cust-kpi-icon" style="background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface)); color: var(--eure-channel-wa);">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
        </div>

        <div class="cust-kpi-card">
            <div>
                <div class="cust-kpi-label">Status Nonaktif</div>
                <div class="cust-kpi-value" style="color: var(--eure-channel-shopee);">{{ $nonaktifCount }}</div>
            </div>
            <div class="cust-kpi-icon" style="background: color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface)); color: var(--eure-channel-shopee);">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                </svg>
            </div>
        </div>
    </section>

    {{-- 3. Tabel Daftar Pelanggan --}}
    <section class="cust-card">
        <div class="cust-toolbar">
            <div class="cust-filter-pills" role="tablist">
                <button type="button" class="cust-pill-btn is-active" data-cust-status="all">
                    Semua ({{ $totalPelanggan }})
                </button>
                <button type="button" class="cust-pill-btn" data-cust-status="aktif">
                    <span class="cust-dot" style="background: var(--eure-channel-wa);"></span>
                    Aktif ({{ $aktifCount }})
                </button>
                <button type="button" class="cust-pill-btn" data-cust-status="nonaktif">
                    <span class="cust-dot" style="background: var(--eure-channel-shopee);"></span>
                    Nonaktif ({{ $nonaktifCount }})
                </button>
            </div>

            <div class="cust-search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="search" id="customerSearchInput" placeholder="Cari nama, email, atau HP..." autocomplete="off">
            </div>
        </div>

        <div class="cust-table-scroll">
            <table class="cust-table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Email &amp; Kontak</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customerList as $cust)
                        @php
                            $custId = $cust->id_pelanggan ?? $cust->id;
                            $kodePelanggan = $cust->kode_pelanggan ?? ('PLG-' . str_pad((string) $custId, 3, '0', STR_PAD_LEFT));
                            $custName = $cust->nama ?? $cust->nama_pelanggan ?? $cust->name ?? 'Pelanggan';
                            $custEmail = $cust->email ?? '-';
                            $custPhone = $cust->no_hp ?? $cust->telepon ?? $cust->no_telepon ?? '-';
                            $custAddress = $cust->alamat ?? 'Belum mengisi alamat';

                            $rawStatus = strtolower(trim((string) ($cust->status ?? $cust->status_akun ?? ($cust->is_active ?? 'aktif'))));
                            $isAktif = in_array($rawStatus, ['aktif', 'active', '1', 'true', '']);
                            $statusSlug = $isAktif ? 'aktif' : 'nonaktif';
                            $statusText = $isAktif ? 'Aktif' : 'Nonaktif';

                            $initials = collect(explode(' ', trim($custName)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => mb_substr($part, 0, 1))
                                ->implode('') ?: 'P';

                            $tanggalDaftar = $cust->created_at
                                ? $cust->created_at->locale('id')->translatedFormat('d M Y')
                                : '-';

                            $joinedLabel = $cust->created_at
                                ? 'Bergabung ' . $tanggalDaftar
                                : $kodePelanggan;

                            $toggleUrl = \Illuminate\Support\Facades\Route::has('admin.pelanggan.status')
                                ? route('admin.pelanggan.status', $custId)
                                : (\Illuminate\Support\Facades\Route::has('admin.pelanggan.toggle')
                                    ? route('admin.pelanggan.toggle', $custId)
                                    : url('/admin/pelanggan/' . $custId . '/status'));

                            $searchBlob = strtolower(implode(' ', [
                                $kodePelanggan,
                                $custName,
                                $custEmail,
                                $custPhone,
                                $custAddress,
                            ]));
                        @endphp

                        <tr class="cust-row"
                            data-status="{{ $statusSlug }}"
                            data-search="{{ $searchBlob }}">
                            <td>
                                <div class="cust-user-cell">
                                    <div class="cust-avatar">{{ $initials }}</div>
                                    <div>
                                        <div class="cust-name">{{ $custName }}</div>
                                        <div class="cust-meta">{{ $joinedLabel }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="cust-email">{{ $custEmail }}</div>
                                <div class="cust-phone">{{ $custPhone }}</div>
                            </td>
                            <td>
                                <div class="cust-address">{{ $custAddress }}</div>
                            </td>
                            <td>
                                @if($isAktif)
                                    <span class="cust-badge cust-badge--aktif">
                                        <span class="cust-dot" style="background: var(--eure-channel-wa);"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="cust-badge cust-badge--nonaktif">
                                        <span class="cust-dot" style="background: var(--eure-channel-shopee);"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div class="cust-action-group">
                                    <button
                                        type="button"
                                        class="cust-btn-detail"
                                        data-id="{{ $kodePelanggan }}"
                                        data-nama="{{ $custName }}"
                                        data-email="{{ $custEmail }}"
                                        data-hp="{{ $custPhone }}"
                                        data-alamat="{{ $custAddress }}"
                                        data-status="{{ $statusText }}"
                                        data-terdaftar="{{ $tanggalDaftar }}"
                                        onclick="openCustomerDetailModal(this)"
                                    >
                                        Detail
                                    </button>

                                    <form action="{{ $toggleUrl }}" method="POST" style="margin: 0; display: inline-flex; align-items: center;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $isAktif ? 'nonaktif' : 'aktif' }}">
                                        <button
                                            type="submit"
                                            class="cust-switch {{ $isAktif ? 'is-on' : '' }}"
                                            title="{{ $isAktif ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}"
                                            aria-label="Ubah status akun {{ $custName }}"
                                        >
                                            <span class="cust-switch-knob"></span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 38px; color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                                Belum ada data pelanggan yang terdaftar.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="customersEmptyRow" style="display: none;">
                        <td colspan="5" style="text-align: center; padding: 38px; color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                            Tidak ada pelanggan yang sesuai dengan filter atau pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- Modal Detail Informasi Pelanggan --}}
<div id="customerDetailModal" class="cust-modal-backdrop" onclick="if(event.target === this) closeCustomerDetailModal()">
    <div class="cust-modal" role="dialog" aria-modal="true" aria-labelledby="custModalTitle">
        <div class="cust-modal-head">
            <div class="cust-modal-title-group">
                <div class="cust-modal-icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                    </svg>
                </div>
                <h3 id="custModalTitle">Detail Informasi Pelanggan</h3>
            </div>
            <button type="button" class="cust-modal-close" onclick="closeCustomerDetailModal()" aria-label="Tutup">×</button>
        </div>

        <div class="cust-detail-list">
            <div class="cust-detail-row">
                <span class="cust-detail-label">ID Pelanggan</span>
                <span class="cust-detail-val" id="detailCustId">-</span>
            </div>
            <div class="cust-detail-row">
                <span class="cust-detail-label">Nama Lengkap</span>
                <span class="cust-detail-val" id="detailCustNama">-</span>
            </div>
            <div class="cust-detail-row">
                <span class="cust-detail-label">Alamat Email</span>
                <span class="cust-detail-val" id="detailCustEmail">-</span>
            </div>
            <div class="cust-detail-row">
                <span class="cust-detail-label">Nomor WhatsApp / HP</span>
                <span class="cust-detail-val" id="detailCustHp">-</span>
            </div>
            <div class="cust-detail-row">
                <span class="cust-detail-label">Alamat Pengiriman</span>
                <span class="cust-detail-val" id="detailCustAlamat">-</span>
            </div>
            <div class="cust-detail-row">
                <span class="cust-detail-label">Status Akun</span>
                <span class="cust-detail-val" id="detailCustStatus">-</span>
            </div>
            <div class="cust-detail-row">
                <span class="cust-detail-label">Terdaftar Sejak</span>
                <span class="cust-detail-val" id="detailCustTerdaftar">-</span>
            </div>
        </div>

        <div class="cust-modal-footer">
            <button type="button" class="cust-btn-close-modal" onclick="closeCustomerDetailModal()">Tutup</button>
        </div>
    </div>
</div>

<script>
    function openCustomerDetailModal(btn) {
        document.getElementById('detailCustId').textContent = btn.getAttribute('data-id') || '-';
        document.getElementById('detailCustNama').textContent = btn.getAttribute('data-nama') || '-';
        document.getElementById('detailCustEmail').textContent = btn.getAttribute('data-email') || '-';
        document.getElementById('detailCustHp').textContent = btn.getAttribute('data-hp') || '-';
        document.getElementById('detailCustAlamat').textContent = btn.getAttribute('data-alamat') || '-';
        document.getElementById('detailCustStatus').textContent = btn.getAttribute('data-status') || '-';
        document.getElementById('detailCustTerdaftar').textContent = btn.getAttribute('data-terdaftar') || '-';

        document.getElementById('customerDetailModal').classList.add('is-open');
    }

    function closeCustomerDetailModal() {
        document.getElementById('customerDetailModal').classList.remove('is-open');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeCustomerDetailModal();
    });

    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('customerSearchInput');
        const filterBtns = document.querySelectorAll('[data-cust-status]');
        const rows = document.querySelectorAll('.cust-row');
        const emptyRow = document.getElementById('customersEmptyRow');

        let activeStatus = 'all';

        function applyCustomerFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            rows.forEach(row => {
                const matchStatus = activeStatus === 'all' || row.getAttribute('data-status') === activeStatus;
                const matchSearch = !q || (row.getAttribute('data-search') || '').includes(q);

                if (matchStatus && matchSearch) {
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

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                filterBtns.forEach(b => b.classList.remove('is-active'));
                this.classList.add('is-active');
                activeStatus = this.getAttribute('data-cust-status');
                applyCustomerFilters();
            });
        });

        searchInput?.addEventListener('input', applyCustomerFilters);
    });
</script>
@endsection

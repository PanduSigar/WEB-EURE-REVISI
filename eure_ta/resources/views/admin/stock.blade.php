@extends('layouts.admin')

@section('content')
@php
    $listProduk = $products ?? \App\Models\Produk::with(['kategori', 'stokPlatform'])->orderBy('nama_produk', 'asc')->get();
    $listPlatform = $platforms ?? \App\Models\Platform::orderBy('id_platform', 'asc')->get();

    $totalUnitSemua = 0;
    $totalUnitWebsite = 0;
    $jumlahSelMenipis = 0;
    $jumlahSelKosong = 0;

    foreach ($listProduk as $prd) {
        foreach ($listPlatform as $plt) {
            $rowStok = $prd->stokPlatform->firstWhere('id_platform', $plt->id_platform);
            $qty = (int) ($rowStok->jumlah_stok ?? 0);

            $totalUnitSemua += $qty;
            if (str_contains(strtolower($plt->nama_platform), 'web')) {
                $totalUnitWebsite += $qty;
            }
            if ($qty === 0) {
                $jumlahSelKosong++;
            } elseif ($qty < 10) {
                $jumlahSelMenipis++;
            }
        }
    }
@endphp

<style>
    .eure-wrap {
        max-width: 1280px;
        margin: 0 auto;
        padding-bottom: 48px;
        color: var(--eure-ink);
    }
    .eure-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.04);
    }
    /* Alert */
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
        font-size: 14px;
        font-weight: 500;
    }
    /* Header */
    .eure-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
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
        margin: 4px 0 0;
    }
    .eure-badge-count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        color: var(--eure-ink);
        white-space: nowrap;
    }
    .eure-dot-green { width: 8px; height: 8px; border-radius: 50%; background: var(--eure-channel-web); display: inline-block; }
    .eure-dot-amber { width: 8px; height: 8px; border-radius: 50%; background: var(--eure-status-critical); display: inline-block; }
    .eure-dot-rose  { width: 8px; height: 8px; border-radius: 50%; background: var(--eure-status-critical); display: inline-block; }

    /* KPI Summary Grid */
    .eure-kpi-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (min-width: 640px) {
        .eure-kpi-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (min-width: 1024px) {
        .eure-kpi-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }
    .eure-kpi-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 1px 2px rgba(30, 41, 59, 0.03);
    }
    .eure-kpi-label {
        font-size: 12.5px;
        font-weight: 600;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-bottom: 4px;
    }
    .eure-kpi-val {
        font-size: 22px;
        font-weight: 700;
        color: var(--eure-ink);
        line-height: 1.2;
    }
    .eure-kpi-sub {
        font-size: 11.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-top: 3px;
    }
    .eure-kpi-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Toolbar */
    .eure-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 18px 24px;
        border-bottom: 1px solid var(--eure-canvas);
    }
    .eure-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .eure-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border-radius: 999px;
        border: 1px solid rgba(30, 41, 59, 0.12);
        background: var(--eure-canvas);
        color: var(--eure-ink);
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .eure-pill:hover {
        border-color: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-brand-navy);
    }
    .eure-pill.active {
        border-color: var(--eure-channel-web);
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-brand-navy);
        box-shadow: 0 1px 2px rgba(30, 41, 59, 0.12);
    }
    .eure-search-wrap {
        position: relative;
        width: 100%;
        max-width: 270px;
    }
    .eure-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        pointer-events: none;
    }
    .eure-search-input {
        width: 100%;
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 11px;
        padding: 8px 13px 8px 34px;
        font-size: 13px;
        color: var(--eure-ink);
        background: var(--eure-canvas);
        transition: all 0.18s ease;
        box-sizing: border-box;
    }
    .eure-search-input:focus {
        outline: none;
        background: var(--eure-surface);
        border-color: var(--eure-brand-navy);
        box-shadow: 0 0 0 4px rgba(47, 62, 122, 0.1);
    }

    /* Table */
    .eure-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .eure-table th {
        background: var(--eure-canvas);
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 13px 18px;
        text-align: left;
        border-bottom: 1px solid rgba(30, 41, 59, 0.12);
        white-space: nowrap;
    }
    .eure-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--eure-canvas);
        vertical-align: middle;
    }
    .eure-table tr:hover td {
        background: var(--eure-canvas);
    }
    .eure-thumb {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid rgba(30, 41, 59, 0.12);
        flex-shrink: 0;
    }
    .eure-avatar {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        border: 1px solid color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-brand-navy);
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .eure-total-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }
    .eure-total-safe   { background: color-mix(in srgb, var(--eure-channel-web) 10%, var(--eure-surface)); color: var(--eure-channel-web); border: 1px solid color-mix(in srgb, var(--eure-channel-web) 28%, var(--eure-surface)); }
    .eure-total-low    { background: color-mix(in srgb, var(--eure-status-critical) 10%, var(--eure-surface)); color: var(--eure-status-critical); border: 1px solid color-mix(in srgb, var(--eure-status-critical) 28%, var(--eure-surface)); }
    .eure-total-empty  { background: color-mix(in srgb, var(--eure-status-critical) 10%, var(--eure-surface)); color: var(--eure-status-critical); border: 1px solid color-mix(in srgb, var(--eure-status-critical) 28%, var(--eure-surface)); }

    /* Compact Interactive Stepper & Save */
    .eure-stock-form {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0;
    }
    .eure-mini-stepper {
        display: inline-flex;
        align-items: center;
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 10px;
        overflow: hidden;
        background: var(--eure-surface);
        transition: all 0.15s ease;
    }
    .eure-mini-stepper.changed {
        border-color: var(--eure-brand-navy);
        box-shadow: 0 0 0 3px rgba(47, 62, 122, 0.12);
    }
    .eure-mini-stepper.is-zero {
        border-color: var(--eure-channel-shopee);
        background: var(--eure-channel-shopee);
    }
    .eure-mini-stepper.is-low {
        border-color: var(--eure-channel-shopee);
        background: var(--eure-channel-shopee);
    }
    .eure-step-btn {
        width: 28px;
        height: 34px;
        border: none;
        background: transparent;
        color: var(--eure-ink);
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s;
    }
    .eure-step-btn:hover {
        background: rgba(30, 41, 59, 0.18);
        color: var(--eure-ink);
    }
    .eure-step-input {
        width: 48px;
        height: 34px;
        border: none;
        border-left: 1px solid rgba(30, 41, 59, 0.12);
        border-right: 1px solid rgba(30, 41, 59, 0.12);
        background: transparent;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
        color: var(--eure-ink);
        -moz-appearance: textfield;
    }
    .eure-step-input::-webkit-outer-spin-button,
    .eure-step-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .eure-step-input:focus {
        outline: none;
    }
    .eure-btn-save {
        height: 34px;
        padding: 0 11px;
        border-radius: 9px;
        border: 1px solid rgba(30, 41, 59, 0.12);
        background: var(--eure-canvas);
        color: var(--eure-ink);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .eure-btn-save:hover {
        border-color: var(--eure-brand-navy);
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-brand-navy);
    }
    .eure-btn-save.ready {
        background: var(--eure-brand-navy);
        border-color: var(--eure-brand-navy);
        color: var(--eure-surface);
        box-shadow: 0 2px 6px rgba(47, 62, 122, 0.22);
    }
    .eure-btn-save.ready:hover {
        background: var(--eure-brand-navy);
    }
</style>

<div class="eure-wrap">

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="eure-alert-success">
            <span>✓ {{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    {{-- Header Halaman --}}
    <div class="eure-card eure-header">
        <div>
            <h1>Manajemen Stok Multichannel</h1>
            <p>Atur dan sinkronkan ketersediaan stok produk Eure di setiap saluran penjualan.</p>
        </div>
        <div class="eure-badge-count">
            <span class="eure-dot-green"></span>
            {{ number_format($totalUnitSemua, 0, ',', '.') }} Unit Tersedia • {{ $listProduk->count() }} SKU
        </div>
    </div>

    {{-- 4 Kartu Statistik Stok --}}
    <div class="eure-kpi-grid">
        <div class="eure-kpi-card">
            <div>
                <div class="eure-kpi-label">Total Seluruh Stok</div>
                <div class="eure-kpi-val">{{ number_format($totalUnitSemua, 0, ',', '.') }} <span style="font-size:13px;font-weight:500;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">pcs</span></div>
                <div class="eure-kpi-sub">Gabungan {{ $listPlatform->count() }} platform</div>
            </div>
            <div class="eure-kpi-icon" style="background:color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));color:var(--eure-brand-navy);">
                <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>

        <div class="eure-kpi-card">
            <div>
                <div class="eure-kpi-label">Alokasi Stok Website</div>
                <div class="eure-kpi-val" style="color:var(--eure-brand-navy);">{{ number_format($totalUnitWebsite, 0, ',', '.') }} <span style="font-size:13px;font-weight:500;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">pcs</span></div>
                <div class="eure-kpi-sub">Etalase utama e-commerce</div>
            </div>
            <div class="eure-kpi-icon" style="background:color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));color:var(--eure-channel-web);">
                <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>
                </svg>
            </div>
        </div>

        <div class="eure-kpi-card">
            <div>
                <div class="eure-kpi-label">Stok Menipis (&lt; 10)</div>
                <div class="eure-kpi-val" style="color:var(--eure-channel-shopee);">{{ $jumlahSelMenipis }} <span style="font-size:13px;font-weight:500;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">slot</span></div>
                <div class="eure-kpi-sub">Perlu segera restock</div>
            </div>
            <div class="eure-kpi-icon" style="background:color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface));color:var(--eure-channel-shopee);">
                <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>

        <div class="eure-kpi-card">
            <div>
                <div class="eure-kpi-label">Stok Kosong (0 pcs)</div>
                <div class="eure-kpi-val" style="color:var(--eure-channel-shopee);">{{ $jumlahSelKosong }} <span style="font-size:13px;font-weight:500;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">slot</span></div>
                <div class="eure-kpi-sub">Tidak tersedia di saluran</div>
            </div>
            <div class="eure-kpi-icon" style="background:color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface));color:var(--eure-channel-shopee);">
                <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Tabel Matriks Stok --}}
    <div class="eure-card" style="padding:0;overflow:hidden;">
        <div class="eure-toolbar">
            {{-- Filter Pills --}}
            <div class="eure-pills" id="stockFilterPills">
                <button type="button" data-filter="all" class="eure-pill active">
                    Semua Produk ({{ $listProduk->count() }})
                </button>
                <button type="button" data-filter="safe" class="eure-pill">
                    <span class="eure-dot-green"></span> Stok Aman
                </button>
                <button type="button" data-filter="low" class="eure-pill">
                    <span class="eure-dot-amber"></span> Stok Menipis (&lt; 10)
                </button>
                <button type="button" data-filter="empty" class="eure-pill">
                    <span class="eure-dot-rose"></span> Ada Stok Kosong (0)
                </button>
            </div>

            {{-- Live Search --}}
            <div class="eure-search-wrap">
                <svg class="eure-search-icon" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="searchStockInput" placeholder="Cari nama produk..." class="eure-search-input">
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="eure-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Total Stok</th>
                        @foreach ($listPlatform as $platform)
                            <th>{{ $platform->nama_platform }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody id="stockTableBody">
                    @forelse ($listProduk as $product)
                        @php
                            $totalProdukStok = 0;
                            $hasEmpty = false;
                            $hasLow = false;

                            foreach ($listPlatform as $plt) {
                                $s = $product->stokPlatform->firstWhere('id_platform', $plt->id_platform);
                                $q = (int) ($s->jumlah_stok ?? 0);
                                $totalProdukStok += $q;
                                if ($q === 0) $hasEmpty = true;
                                elseif ($q < 10) $hasLow = true;
                            }

                            $inisial = strtoupper(substr($product->nama_produk, 0, 2));
                            $totalClass = $totalProdukStok === 0
                                ? 'eure-total-empty'
                                : ($totalProdukStok < 10 ? 'eure-total-low' : 'eure-total-safe');
                        @endphp
                        <tr
                            data-has-empty="{{ $hasEmpty ? '1' : '0' }}"
                            data-has-low="{{ $hasLow ? '1' : '0' }}"
                            data-is-safe="{{ (!$hasEmpty && !$hasLow) ? '1' : '0' }}"
                        >
                            <td>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    @if (!empty($product->foto))
                                        <img src="{{ $product->foto_url }}" alt="{{ $product->nama_produk }}" class="eure-thumb" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                        <div class="eure-avatar" style="display:none;">{{ $inisial }}</div>
                                    @else
                                        <div class="eure-avatar">{{ $inisial }}</div>
                                    @endif
                                    <div>
                                        <div style="font-weight:600;color:var(--eure-ink);">{{ $product->nama_produk }}</div>
                                        <div style="font-size:11.5px;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));margin-top:2px;">{{ $product->kategori->nama_kategori ?? 'Umum' }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="eure-total-pill {{ $totalClass }}">
                                    {{ $totalProdukStok }} pcs
                                </span>
                            </td>

                            @foreach ($listPlatform as $platform)
                                @php
                                    $stokRow = $product->stokPlatform->firstWhere('id_platform', $platform->id_platform);
                                    $nilaiStok = (int) ($stokRow->jumlah_stok ?? 0);
                                    $stateClass = $nilaiStok === 0 ? 'is-zero' : ($nilaiStok < 10 ? 'is-low' : '');
                                @endphp
                                <td>
                                    <form action="{{ url('/admin/stok') }}" method="POST" class="eure-stock-form">
                                        @csrf
                                        <input type="hidden" name="id_produk" value="{{ $product->id_produk }}">
                                        <input type="hidden" name="id_platform" value="{{ $platform->id_platform }}">

                                        <div class="eure-mini-stepper {{ $stateClass }}" data-initial="{{ $nilaiStok }}">
                                            <button type="button" class="eure-step-btn" onclick="stepStock(this, -1)">−</button>
                                            <input
                                                type="number"
                                                name="jumlah_stok"
                                                min="0"
                                                value="{{ $nilaiStok }}"
                                                class="eure-step-input"
                                                oninput="markStockChanged(this)"
                                            >
                                            <button type="button" class="eure-step-btn" onclick="stepStock(this, 1)">+</button>
                                        </div>

                                        <button type="submit" class="eure-btn-save">Simpan</button>
                                    </form>
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 2 + $listPlatform->count() }}" style="text-align:center;padding:36px;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                                Belum ada data produk untuk diatur stoknya.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // 1. Stepper (- / +) & Deteksi Perubahan Angka Stok
    function stepStock(btn, delta) {
        const stepper = btn.closest('.eure-mini-stepper');
        const input = stepper.querySelector('.eure-step-input');
        const current = parseInt(input.value || 0, 10);
        const next = Math.max(0, current + delta);
        input.value = next;
        markStockChanged(input);
    }

    function markStockChanged(input) {
        const stepper = input.closest('.eure-mini-stepper');
        const form = input.closest('.eure-stock-form');
        const saveBtn = form.querySelector('.eure-btn-save');
        const initial = parseInt(stepper.getAttribute('data-initial'), 10);
        const current = parseInt(input.value || 0, 10);

        if (current !== initial) {
            stepper.classList.add('changed');
            saveBtn.classList.add('ready');
            saveBtn.textContent = 'Simpan ✓';
        } else {
            stepper.classList.remove('changed');
            saveBtn.classList.remove('ready');
            saveBtn.textContent = 'Simpan';
        }
    }

    // 2. Filter Pill & Live Search Gabungan
    const filterPills = document.querySelectorAll('#stockFilterPills .eure-pill');
    const searchInput = document.getElementById('searchStockInput');
    const stockRows = document.querySelectorAll('#stockTableBody tr[data-has-empty]');
    let currentFilter = 'all';

    function filterStockTable() {
        const keyword = searchInput.value.toLowerCase().trim();
        stockRows.forEach(row => {
            const textMatch = row.textContent.toLowerCase().includes(keyword);
            let statusMatch = true;

            if (currentFilter === 'safe') {
                statusMatch = row.getAttribute('data-is-safe') === '1';
            } else if (currentFilter === 'low') {
                statusMatch = row.getAttribute('data-has-low') === '1';
            } else if (currentFilter === 'empty') {
                statusMatch = row.getAttribute('data-has-empty') === '1';
            }

            row.style.display = (textMatch && statusMatch) ? '' : 'none';
        });
    }

    filterPills.forEach(pill => {
        pill.addEventListener('click', () => {
            filterPills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            currentFilter = pill.getAttribute('data-filter');
            filterStockTable();
        });
    });

    searchInput.addEventListener('input', filterStockTable);
</script>
@endsection

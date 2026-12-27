@extends('layouts.owner')

@section('content')
<style>
    .stock-wrap {
        max-width: 1380px;
        margin: 0 auto;
        padding-bottom: 50px;
        color: var(--eure-ink);
    }

    .stock-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .stock-toolbar {
        padding: 18px 24px;
        border-bottom: 1px solid var(--eure-canvas);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .stock-toolbar-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .stock-filters {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .stock-filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        color: var(--eure-ink);
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .stock-filter-btn:hover {
        background: var(--eure-canvas);
        color: var(--eure-ink);
    }

    .stock-filter-btn.is-active {
        background: var(--eure-ink);
        color: var(--eure-surface);
        border-color: var(--eure-ink);
    }

    .stock-search-wrap {
        position: relative;
        min-width: 240px;
    }

    .stock-search-wrap svg {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .stock-search-wrap input {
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

    .stock-search-wrap input:focus {
        border-color: var(--eure-ink);
        background: var(--eure-surface);
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.06);
    }

    .stock-table-scroll {
        overflow-x: auto;
    }

    .stock-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .stock-table th {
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

    .stock-table td {
        padding: 18px 22px;
        font-size: 13px;
        color: var(--eure-ink);
        border-bottom: 1px solid var(--eure-canvas);
        vertical-align: middle;
    }

    .stock-table tr:last-child td {
        border-bottom: 0;
    }

    .stock-table tr:hover td {
        background: var(--eure-canvas);
    }

    .stock-product-cell {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .stock-product-thumb {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        flex-shrink: 0;
    }

    .stock-product-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .stock-product-name {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--eure-ink);
    }

    .stock-category-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        color: var(--eure-ink);
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        white-space: nowrap;
    }

    .stock-price {
        font-weight: 600;
        color: var(--eure-ink);
        white-space: nowrap;
    }

    .stock-platform-stack {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }

    .stock-plat-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .stock-plat-pill--web {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-channel-web);
        border: 1px solid color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
    }

    .stock-plat-pill--shopee {
        background: var(--eure-canvas);
        color: var(--eure-ink);
        border: 1px solid rgba(30, 41, 59, 0.12);
    }

    .stock-plat-pill--whatsapp {
        background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        color: var(--eure-channel-wa);
        border: 1px solid color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
    }

    .stock-plat-pill--empty {
        background: var(--eure-canvas);
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        border: 1px solid rgba(30, 41, 59, 0.12);
    }

    .stock-total-val {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--eure-ink);
        white-space: nowrap;
    }

    .stock-total-val--zero {
        color: var(--eure-channel-shopee);
    }

    .stock-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .stock-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .stock-status-pill--available {
        background: color-mix(in srgb, var(--eure-channel-web) 10%, var(--eure-surface));
        color: var(--eure-channel-web);
        border: 1px solid color-mix(in srgb, var(--eure-channel-web) 28%, var(--eure-surface));
    }
    .stock-status-pill--available .stock-status-dot { background: var(--eure-channel-web); }

    .stock-status-pill--critical {
        background: color-mix(in srgb, var(--eure-status-critical) 10%, var(--eure-surface));
        color: var(--eure-status-critical);
        border: 1px solid color-mix(in srgb, var(--eure-status-critical) 28%, var(--eure-surface));
    }
    .stock-status-pill--critical .stock-status-dot { background: var(--eure-status-critical); }

    .stock-status-pill--empty {
        background: color-mix(in srgb, var(--eure-status-critical) 10%, var(--eure-surface));
        color: var(--eure-status-critical);
        border: 1px solid color-mix(in srgb, var(--eure-status-critical) 28%, var(--eure-surface));
    }
    .stock-status-pill--empty .stock-status-dot { background: var(--eure-status-critical); }
</style>

@php
    $totalProducts = $products->count();
    $countAvailable = $products->filter(fn($p) => ($p->total_stok ?? 0) >= 5)->count();
    $countCritical = $products->filter(fn($p) => ($p->total_stok ?? 0) > 0 && ($p->total_stok ?? 0) < 5)->count();
    $countEmpty = $products->filter(fn($p) => ($p->total_stok ?? 0) == 0)->count();
@endphp

<div class="stock-wrap">
    <header class="admin-welcome" style="margin-bottom: 22px;">
        <div>
            <h1>Monitoring Produk &amp; Stok</h1>
            <p>Pantau ketersediaan stok hijab secara real-time di seluruh saluran penjualan.</p>
        </div>
        <div class="admin-date">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7h16v13H4V7Zm-1-3h18v3H3V4Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                <path d="M9 11h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            {{ $totalProducts }} Produk Terdaftar
        </div>
    </header>

    <section class="stock-card">
        <div class="stock-toolbar">
            <div class="stock-filters" role="tablist">
                <button type="button" class="stock-filter-btn is-active" data-stock-filter="all">
                    Semua ({{ $totalProducts }})
                </button>
                <button type="button" class="stock-filter-btn" data-stock-filter="available">
                    Tersedia ({{ $countAvailable }})
                </button>
                <button type="button" class="stock-filter-btn" data-stock-filter="critical">
                    Stok Kritis ({{ $countCritical }})
                </button>
                <button type="button" class="stock-filter-btn" data-stock-filter="empty">
                    Stok Habis ({{ $countEmpty }})
                </button>
            </div>

            <div class="stock-toolbar-actions">
                <a href="{{ route('owner.stock-monitor.export') }}" class="owner-export-link">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <path d="m7 10 5 5 5-5M12 15V3"></path>
                    </svg>
                    Ekspor CSV
                </a>
                <div class="stock-search-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="search" id="stockSearchInput" placeholder="Cari produk atau kategori..." autocomplete="off">
                </div>
            </div>
        </div>

        <div class="stock-table-scroll">
            <table class="stock-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga Satuan</th>
                        <th>Alokasi Stok Platform</th>
                        <th>Total Stok</th>
                        <th>Status Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        @php
                            $totalStok = (int) ($product->total_stok ?? 0);
                            $statusKey = $totalStok === 0 ? 'empty' : ($totalStok < 5 ? 'critical' : 'available');
                            $categoryName = $product->kategori->nama_kategori ?? 'Umum';
                            $fotoPath = $product->foto
                                ? (str_starts_with($product->foto, 'http') ? $product->foto : asset($product->foto))
                                : asset('images/products/eure-black.jpg');
                            $searchText = strtolower($product->nama_produk . ' ' . $categoryName);
                        @endphp
                        <tr class="stock-row" data-status="{{ $statusKey }}" data-search="{{ $searchText }}">
                            <td>
                                <div class="stock-product-cell">
                                    <img src="{{ $fotoPath }}" alt="{{ $product->nama_produk }}" class="stock-product-thumb">
                                    <div class="stock-product-meta">
                                        <span class="stock-product-name">{{ $product->nama_produk }}</span>
                                        <span class="stock-category-badge">{{ $categoryName }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="stock-price">
                                Rp {{ number_format($product->harga ?? 0, 0, ',', '.') }}
                            </td>
                            <td>
                                <div class="stock-platform-stack">
                                    @foreach($platforms as $platform)
                                        @php
                                            $stokRow = $product->stokPlatform->firstWhere('id_platform', $platform->id_platform);
                                            $qty = (int) ($stokRow->jumlah_stok ?? 0);
                                            $platLower = strtolower($platform->nama_platform);
                                            $shortName = $platLower === 'website' ? 'Web' : $platform->nama_platform;
                                            $pillClass = $qty === 0
                                                ? 'stock-plat-pill--empty'
                                                : ($platLower === 'website'
                                                    ? 'stock-plat-pill--web'
                                                    : ($platLower === 'whatsapp' ? 'stock-plat-pill--whatsapp' : 'stock-plat-pill--shopee'));
                                        @endphp
                                        <span class="stock-plat-pill {{ $pillClass }}">
                                            {{ $shortName }}: {{ $qty }} Pcs
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <span class="stock-total-val {{ $totalStok === 0 ? 'stock-total-val--zero' : '' }}">
                                    {{ number_format($totalStok, 0, ',', '.') }} Pcs
                                </span>
                            </td>
                            <td>
                                @if($totalStok === 0)
                                    <span class="stock-status-pill stock-status-pill--empty">
                                        <span class="stock-status-dot"></span>
                                        Stok Habis
                                    </span>
                                @elseif($totalStok < 5)
                                    <span class="stock-status-pill stock-status-pill--critical">
                                        <span class="stock-status-dot"></span>
                                        Stok Kritis (&lt;5 Pcs)
                                    </span>
                                @else
                                    <span class="stock-status-pill stock-status-pill--available">
                                        <span class="stock-status-dot"></span>
                                        Tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 36px; color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                                Belum ada data produk.
                            </td>
                        </tr>
                    @endforelse
                    <tr id="stockEmptyRow" style="display: none;">
                        <td colspan="5" style="text-align: center; padding: 36px; color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">
                            Tidak ada produk yang cocok dengan filter atau kata kunci.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('stockSearchInput');
        const filterBtns = document.querySelectorAll('[data-stock-filter]');
        const rows = document.querySelectorAll('.stock-row');
        const emptyRow = document.getElementById('stockEmptyRow');

        let activeFilter = 'all';

        function applyStockFilters() {
            const query = (searchInput?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            rows.forEach(row => {
                const status = row.getAttribute('data-status');
                const search = row.getAttribute('data-search') || '';

                const matchesStatus = (activeFilter === 'all') || (status === activeFilter);
                const matchesQuery = (!query) || (search.includes(query));

                if (matchesStatus && matchesQuery) {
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
                activeFilter = this.getAttribute('data-stock-filter');
                applyStockFilters();
            });
        });

        searchInput?.addEventListener('input', applyStockFilters);
    });
</script>
@endsection

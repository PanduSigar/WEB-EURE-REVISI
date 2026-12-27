@extends('layouts.admin')

@section('content')
<style>
    .plat-wrap {
        max-width: 1380px;
        margin: 0 auto;
        padding-bottom: 50px;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
        color: var(--eure-ink);
    }

    .plat-wrap * {
        box-sizing: border-box;
    }

    /* Alert Messages */
    .plat-alert {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 18px;
    }
    .plat-alert--success {
        background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        border: 1px solid color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        color: var(--eure-channel-wa);
    }
    .plat-alert--error {
        background: var(--eure-channel-shopee);
        border: 1px solid var(--eure-channel-shopee);
        color: var(--eure-channel-shopee);
    }

    /* 1. Header Card (Selaras Kelola Pesanan Website) */
    .plat-header {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 24px 28px;
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.03);
        margin-bottom: 20px;
    }

    .plat-header h1 {
        font-size: clamp(20px, 2.2vw, 24px);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--eure-ink);
        margin: 0 0 6px;
        line-height: 1.25;
    }

    .plat-header p {
        font-size: 14px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin: 0;
        line-height: 1.5;
    }

    /* 2. Add Platform Card */
    .plat-add-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 22px 26px;
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.03);
        margin-bottom: 28px;
    }

    .plat-add-head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .plat-add-icon {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-channel-web);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .plat-add-title {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0;
    }

    .plat-add-form {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    @media (max-width: 640px) {
        .plat-add-form {
            flex-direction: column;
            align-items: stretch;
        }
    }

    .plat-input {
        flex: 1;
        height: 44px;
        padding: 0 16px;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 11px;
        font-family: inherit;
        font-size: 13.5px;
        color: var(--eure-ink);
        outline: none;
        transition: all 0.15s ease;
    }

    .plat-input::placeholder {
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .plat-input:focus {
        background: var(--eure-surface);
        border-color: var(--eure-channel-web);
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.08);
    }

    .plat-btn-primary {
        height: 44px;
        padding: 0 20px;
        background: var(--eure-channel-web);
        color: var(--eure-surface);
        border: none;
        border-radius: 11px;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.15s ease, transform 0.1s ease;
    }

    .plat-btn-primary:hover {
        background: var(--eure-channel-web);
    }

    /* 3. Section Toolbar */
    .plat-section-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 18px;
    }

    .plat-section-title {
        font-size: 16px;
        font-weight: 700;
        letter-spacing: -0.01em;
        color: var(--eure-ink);
        margin: 0 0 3px;
    }

    .plat-section-sub {
        font-size: 13px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin: 0;
    }

    .plat-search-wrap {
        position: relative;
        min-width: 260px;
    }

    .plat-search-wrap svg {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        pointer-events: none;
    }

    .plat-search-wrap input {
        width: 100%;
        height: 38px;
        padding: 0 14px 0 36px;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 10px;
        font-family: inherit;
        font-size: 12.5px;
        color: var(--eure-ink);
        outline: none;
        transition: all 0.15s ease;
    }

    .plat-search-wrap input:focus {
        border-color: var(--eure-channel-web);
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.08);
    }

    /* 4. Platform Cards Grid (Proporsional & Clean) */
    .plat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    @media (max-width: 1080px) {
        .plat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .plat-grid {
            grid-template-columns: 1fr;
        }
    }

    .plat-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 20px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        box-shadow: 0 1px 2px rgba(30, 41, 59, 0.03);
        transition: all 0.18s ease;
    }

    .plat-card:hover {
        border-color: rgba(30, 41, 59, 0.12);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -6px rgba(30, 41, 59, 0.07);
    }

    .plat-card-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .plat-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .plat-icon-box--web {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-channel-web);
        border: 1px solid color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
    }

    .plat-icon-box--shopee {
        background: color-mix(in srgb, var(--eure-channel-shopee) 10%, var(--eure-surface));
        color: var(--eure-channel-shopee);
        border: 1px solid color-mix(in srgb, var(--eure-channel-shopee) 28%, var(--eure-surface));
    }

    .plat-icon-box--whatsapp {
        background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        color: var(--eure-channel-wa);
        border: 1px solid color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
    }

    .plat-icon-box--default {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-channel-web);
        border: 1px solid color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
    }

    .plat-info {
        min-width: 0;
    }

    .plat-name {
        font-size: 15px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0 0 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .plat-desc {
        font-size: 12.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .plat-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-shrink: 0;
    }

    .plat-action-btn {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        border: 1px solid rgba(30, 41, 59, 0.12);
        background: var(--eure-surface);
        color: var(--eure-ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .plat-action-btn--edit:hover {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        border-color: color-mix(in srgb, var(--eure-channel-web) 28%, var(--eure-surface));
        color: var(--eure-channel-web);
    }

    .plat-action-btn--delete:hover {
        background: color-mix(in srgb, var(--eure-status-critical) 10%, var(--eure-surface));
        border-color: color-mix(in srgb, var(--eure-status-critical) 28%, var(--eure-surface));
        color: var(--eure-status-critical);
    }

    .plat-empty-box {
        grid-column: 1 / -1;
        background: var(--eure-surface);
        border: 1px dashed rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 38px 20px;
        text-align: center;
        font-size: 13.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    /* Edit Modal */
    .plat-modal-backdrop {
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

    .plat-modal-backdrop.is-open {
        display: flex;
    }

    .plat-modal {
        width: 100%;
        max-width: 430px;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 20px 35px -10px rgba(30, 41, 59, 0.18);
    }

    .plat-modal h3 {
        font-size: 17px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0 0 6px;
    }

    .plat-modal p {
        font-size: 13px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin: 0 0 18px;
    }

    .plat-modal-label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--eure-ink);
        margin-bottom: 7px;
    }

    .plat-modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .plat-btn-cancel {
        height: 40px;
        padding: 0 16px;
        background: var(--eure-canvas);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 10px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        color: var(--eure-ink);
        cursor: pointer;
    }

    .plat-btn-cancel:hover {
        background: var(--eure-canvas);
        color: var(--eure-ink);
    }
</style>

<div class="plat-wrap">
    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="plat-alert plat-alert--success">
            <span>✓ {{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    @if(session('error'))
        <div class="plat-alert plat-alert--error">
            <span>⚠ {{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    @if($errors->any())
        <div class="plat-alert plat-alert--error">
            <span>⚠ {{ $errors->first() }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    {{-- 1. Header Banner --}}
    <header class="plat-header">
        <h1>Manajemen Platform Penjualan</h1>
        <p>Kelola saluran penjualan dan distribusi stok multichannel Eure.</p>
    </header>

    {{-- 2. Tambah Saluran Platform Baru --}}
    <section class="plat-add-card">
        <div class="plat-add-head">
            <span class="plat-add-icon">+</span>
            <h2 class="plat-add-title">Tambah Saluran Platform Baru</h2>
        </div>

        <form action="{{ url('/admin/platform') }}" method="POST" class="plat-add-form">
            @csrf
            <input
                type="text"
                name="nama_platform"
                value="{{ old('nama_platform') }}"
                placeholder="Masukkan nama saluran baru (contoh: TikTok Shop, Tokopedia, Instagram)..."
                required
                class="plat-input"
                autocomplete="off"
            >
            <button type="submit" class="plat-btn-primary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Tambah Platform</span>
            </button>
        </form>
    </section>

    {{-- 3. Daftar Saluran Terdaftar --}}
    <section>
        <div class="plat-section-head">
            <div>
                <h2 class="plat-section-title">Daftar Saluran Terdaftar</h2>
                <p class="plat-section-sub">Setiap saluran terhubung langsung dengan pembagian stok dan pencatatan pesanan.</p>
            </div>

            <div class="plat-search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="search" id="platformSearchInput" placeholder="Cari nama platform..." autocomplete="off">
            </div>
        </div>

        <div class="plat-grid" id="platformCardsGrid">
            @forelse($platforms as $platform)
                @php
                    $platId = $platform->id_platform ?? $platform->id;
                    $platName = $platform->nama_platform;
                    $slug = \Illuminate\Support\Str::slug($platName);

                    if ($slug === 'web' || str_contains($slug, 'website')) {
                        $themeClass = 'plat-icon-box--web';
                        $subtitle = 'Etalase Utama E-Commerce';
                        $iconType = 'web';
                    } elseif (str_contains($slug, 'shopee')) {
                        $themeClass = 'plat-icon-box--shopee';
                        $subtitle = 'Saluran Marketplace';
                        $iconType = 'shopee';
                    } elseif ($slug === 'wa' || str_contains($slug, 'whatsapp')) {
                        $themeClass = 'plat-icon-box--whatsapp';
                        $subtitle = 'Pemesanan Chat Langsung';
                        $iconType = 'whatsapp';
                    } elseif ($slug === 'ig' || str_contains($slug, 'instagram')) {
                        $themeClass = 'plat-icon-box--default';
                        $subtitle = 'Platform Media Sosial';
                        $iconType = 'instagram';
                    } elseif (str_contains($slug, 'tiktok')) {
                        $themeClass = 'plat-icon-box--default';
                        $subtitle = 'Platform Media Sosial';
                        $iconType = 'tiktok';
                    } elseif (str_contains($slug, 'tokopedia')) {
                        $themeClass = 'plat-icon-box--default';
                        $subtitle = 'Saluran Marketplace';
                        $iconType = 'tokopedia';
                    } else {
                        $themeClass = 'plat-icon-box--default';
                        $subtitle = 'Saluran Penjualan Multichannel';
                        $iconType = 'default';
                    }
                @endphp

                <article class="plat-card platform-item-card" data-name="{{ strtolower($platName . ' ' . $subtitle) }}">
                    <div class="plat-card-left">
                        <div class="plat-icon-box {{ $themeClass }}">
                            @if($iconType === 'web')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="2" y1="12" x2="22" y2="12"></line>
                                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                </svg>
                            @elseif($iconType === 'shopee')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                </svg>
                            @elseif($iconType === 'whatsapp')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                </svg>
                            @elseif($iconType === 'instagram')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                                    <circle cx="12" cy="12" r="4"></circle>
                                    <circle cx="18" cy="6" r="0.8" fill="currentColor" stroke="none"></circle>
                                </svg>
                            @elseif($iconType === 'tiktok')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 4v11.2a4.2 4.2 0 1 1-3.2-4.1"></path>
                                    <path d="M14 4c.5 2.5 2.2 4.1 5 4.5"></path>
                                </svg>
                            @elseif($iconType === 'tokopedia')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 10V6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5V10"></path>
                                    <path d="M4 10h16l-1 10H5L4 10z"></path>
                                    <circle cx="9" cy="13" r="0.8" fill="currentColor" stroke="none"></circle>
                                    <circle cx="15" cy="13" r="0.8" fill="currentColor" stroke="none"></circle>
                                    <path d="M9 16c1.7 1.4 4.3 1.4 6 0"></path>
                                </svg>
                            @else
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                    <polyline points="2 17 12 22 22 17"></polyline>
                                    <polyline points="2 12 12 17 22 12"></polyline>
                                </svg>
                            @endif
                        </div>

                        <div class="plat-info">
                            <h3 class="plat-name">{{ $platName }}</h3>
                            <p class="plat-desc">{{ $subtitle }}</p>
                        </div>
                    </div>

                    <div class="plat-actions">
                        <button
                            type="button"
                            class="plat-action-btn plat-action-btn--edit"
                            title="Edit Platform"
                            onclick="openEditPlatformModal('{{ $platId }}', '{{ addslashes($platName) }}')"
                        >
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                        </button>

                        <form action="{{ url('/admin/platform/' . $platId) }}" method="POST" style="margin:0;" onsubmit="return confirm('Hapus saluran {{ addslashes($platName) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="plat-action-btn plat-action-btn--delete" title="Hapus Platform">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="plat-empty-box">
                    Belum ada saluran platform yang terdaftar.
                </div>
            @endforelse

            <div id="platformEmptySearch" class="plat-empty-box" style="display: none;">
                Tidak ada platform yang sesuai dengan kata kunci pencarian.
            </div>
        </div>
    </section>
</div>

{{-- Modal Edit Nama Platform --}}
<div id="editPlatformModal" class="plat-modal-backdrop" onclick="if(event.target === this) closeEditPlatformModal()">
    <div class="plat-modal">
        <h3>Edit Saluran Platform</h3>
        <p>Perbarui nama saluran penjualan yang terdaftar pada sistem.</p>

        <form id="editPlatformForm" method="POST">
            @csrf
            @method('PUT')
            <label for="editPlatformNameInput" class="plat-modal-label">Nama Platform</label>
            <input type="text" id="editPlatformNameInput" name="nama_platform" required class="plat-input" style="width:100%;">

            <div class="plat-modal-footer">
                <button type="button" class="plat-btn-cancel" onclick="closeEditPlatformModal()">Batal</button>
                <button type="submit" class="plat-btn-primary" style="height:40px;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    const platformSearchInput = document.getElementById('platformSearchInput');
    const platformCards = document.querySelectorAll('.platform-item-card');
    const platformEmptySearch = document.getElementById('platformEmptySearch');

    platformSearchInput?.addEventListener('input', function () {
        const keyword = this.value.trim().toLowerCase();
        let visible = 0;

        platformCards.forEach(card => {
            const match = !keyword || (card.getAttribute('data-name') || '').includes(keyword);
            card.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        if (platformEmptySearch) {
            platformEmptySearch.style.display = (visible === 0 && platformCards.length > 0) ? '' : 'none';
        }
    });

    function openEditPlatformModal(id, currentName) {
        const modal = document.getElementById('editPlatformModal');
        const form = document.getElementById('editPlatformForm');
        const input = document.getElementById('editPlatformNameInput');

        form.action = '/admin/platform/' + id;
        input.value = currentName;
        modal.classList.add('is-open');
        setTimeout(() => input.focus(), 50);
    }

    function closeEditPlatformModal() {
        document.getElementById('editPlatformModal').classList.remove('is-open');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeEditPlatformModal();
    });
</script>
@endsection

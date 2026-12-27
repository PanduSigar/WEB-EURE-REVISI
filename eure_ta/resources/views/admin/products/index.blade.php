@extends('layouts.admin')

@section('content')
<style>
    .eure-wrap {
        max-width: 1240px;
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
    .eure-alert-error {
        background: var(--eure-channel-shopee);
        border: 1px solid var(--eure-channel-shopee);
        color: var(--eure-channel-shopee);
        padding: 14px 18px;
        border-radius: 14px;
        margin-bottom: 20px;
        font-size: 13px;
    }
    /* Header */
    .eure-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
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
    .eure-dot-green {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--eure-channel-wa);
    }
    /* Grid 2 Kolom */
    .eure-form-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
        align-items: start;
        margin-bottom: 32px;
    }
    @media (min-width: 1024px) {
        .eure-form-grid {
            grid-template-columns: 1.4fr 1fr;
        }
    }
    .eure-col-stack {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    /* Section Title */
    .eure-sec-head {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 16px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--eure-canvas);
    }
    .eure-sec-num {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-brand-navy);
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .eure-sec-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0;
    }
    /* Form Controls */
    .eure-field {
        margin-bottom: 20px;
    }
    .eure-field:last-child {
        margin-bottom: 0;
    }
    .eure-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--eure-ink);
        margin-bottom: 8px;
    }
    .eure-req {
        color: var(--eure-channel-shopee);
    }
    .eure-input, .eure-textarea, .eure-select {
        width: 100%;
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 12px;
        padding: 11px 14px;
        font-size: 14px;
        color: var(--eure-ink);
        background: var(--eure-surface);
        transition: all 0.18s ease;
        box-sizing: border-box;
    }
    .eure-input:focus, .eure-textarea:focus, .eure-select:focus {
        outline: none;
        border-color: var(--eure-brand-navy);
        box-shadow: 0 0 0 4px rgba(47, 62, 122, 0.1);
    }
    .eure-helper {
        font-size: 12px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin-top: 6px;
    }
    /* Category Pills */
    .eure-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .eure-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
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
    .eure-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: rgba(30, 41, 59, 0.12);
    }
    .eure-pill.active .eure-pill-dot {
        background: var(--eure-channel-wa);
    }
    .eure-pill-check {
        display: none;
        color: var(--eure-brand-navy);
        font-weight: 700;
    }
    .eure-pill.active .eure-pill-check {
        display: inline;
    }
    /* Template Button */
    .eure-desc-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 8px;
    }
    .eure-btn-template {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-brand-navy);
        border: 1px solid color-mix(in srgb, var(--eure-channel-web) 28%, var(--eure-surface));
        border-radius: 8px;
        padding: 5px 11px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .eure-btn-template:hover {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
    }
    /* Harga & Stok Row */
    .eure-two-col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .eure-price-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .eure-price-prefix {
        position: absolute;
        left: 14px;
        font-size: 13.5px;
        font-weight: 600;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        pointer-events: none;
    }
    .eure-price-input {
        padding-left: 38px;
        font-weight: 600;
    }
    .eure-stepper {
        display: flex;
        align-items: center;
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 12px;
        overflow: hidden;
        background: var(--eure-surface);
    }
    .eure-stepper button {
        width: 40px;
        height: 42px;
        border: none;
        background: var(--eure-canvas);
        color: var(--eure-ink);
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s;
    }
    .eure-stepper button:hover {
        background: rgba(30, 41, 59, 0.12);
    }
    .eure-stepper input {
        width: 100%;
        border: none;
        text-align: center;
        font-size: 14px;
        font-weight: 600;
        color: var(--eure-ink);
    }
    .eure-stepper input:focus {
        outline: none;
    }
    /* Dropzone Foto */
    .eure-dropzone {
        border: 2px dashed rgba(30, 41, 59, 0.12);
        background: var(--eure-canvas);
        border-radius: 14px;
        padding: 28px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .eure-dropzone:hover, .eure-dropzone.dragover {
        border-color: var(--eure-brand-navy);
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
    }
    .eure-upload-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        color: var(--eure-brand-navy);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
        box-shadow: 0 2px 6px rgba(30, 41, 59, 0.05);
    }
    .eure-preview-img {
        width: 100%;
        max-height: 230px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid rgba(30, 41, 59, 0.12);
    }
    /* Toggle Switches */
    .eure-toggle-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 12px 0;
        border-bottom: 1px solid var(--eure-canvas);
        cursor: pointer;
    }
    .eure-toggle-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .eure-switch {
        position: relative;
        width: 44px;
        height: 24px;
        flex-shrink: 0;
    }
    .eure-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .eure-slider {
        position: absolute;
        inset: 0;
        background: rgba(30, 41, 59, 0.12);
        border-radius: 999px;
        transition: 0.22s;
    }
    .eure-slider::before {
        content: "";
        position: absolute;
        width: 18px;
        height: 18px;
        left: 3px;
        top: 3px;
        background: var(--eure-surface);
        border-radius: 50%;
        transition: 0.22s;
        box-shadow: 0 1px 2px rgba(30, 41, 59, 0.15);
    }
    .eure-switch input:checked + .eure-slider {
        background: var(--eure-channel-wa);
    }
    .eure-switch input:checked + .eure-slider::before {
        transform: translateX(20px);
    }
    /* Primary Submit Button */
    .eure-btn-submit {
        width: 100%;
        background: var(--eure-brand-navy);
        color: var(--eure-surface);
        border: none;
        border-radius: 12px;
        padding: 14px 20px;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(47, 62, 122, 0.2);
        transition: all 0.18s ease;
    }
    .eure-btn-submit:hover {
        background: var(--eure-brand-navy);
        transform: translateY(-1px);
    }
    /* Table */
    .eure-table-head-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--eure-canvas);
    }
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
        padding: 13px 20px;
        text-align: left;
        border-bottom: 1px solid rgba(30, 41, 59, 0.12);
    }
    .eure-table td {
        padding: 14px 20px;
        border-bottom: 1px solid var(--eure-canvas);
        vertical-align: middle;
    }
    .eure-table tr:hover td {
        background: var(--eure-canvas);
    }
    .eure-thumb {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid rgba(30, 41, 59, 0.12);
        flex-shrink: 0;
    }
    .eure-avatar {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-brand-navy);
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .eure-status-active {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        color: var(--eure-channel-wa);
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .eure-status-inactive {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--eure-canvas);
        color: var(--eure-ink);
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .eure-btn-edit {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        color: var(--eure-ink);
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .eure-btn-edit:hover {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        border-color: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
    }
    .eure-btn-del {
        background: color-mix(in srgb, var(--eure-status-critical) 10%, var(--eure-surface));
        border: 1px solid color-mix(in srgb, var(--eure-status-critical) 28%, var(--eure-surface));
        color: var(--eure-status-critical);
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .eure-btn-del:hover {
        background: color-mix(in srgb, var(--eure-status-critical) 16%, var(--eure-surface));
    }
    /* Modal */
    .eure-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(30, 41, 59, 0.5);
        backdrop-filter: blur(2px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        z-index: 999;
    }
    .eure-modal-backdrop.open {
        display: flex;
    }
    .eure-modal-box {
        background: var(--eure-surface);
        width: 100%;
        max-width: 500px;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 20px 35px rgba(30, 41, 59, 0.2);
    }
</style>

<div class="eure-wrap">

    {{-- Alert Sukses / Error --}}
    @if (session('success'))
        <div class="eure-alert-success">
            <span>✓ {{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="eure-alert-error">
            <strong>Periksa kembali input Anda:</strong>
            <ul style="margin:6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Header --}}
    <div class="eure-card eure-header">
        <div>
            <h1>Upload Produk</h1>
            <p>Unggah gambar dan lengkapi detail produk baru untuk ditampilkan di katalog Eure.</p>
        </div>
        <div class="eure-badge-count">
            <span class="eure-dot-green"></span>
            Total {{ $products->count() }} Produk Terdaftar
        </div>
    </div>

    {{-- Form 2 Kolom --}}
    <form action="/admin/produk" method="POST" enctype="multipart/form-data" class="eure-form-grid">
        @csrf

        {{-- KOLOM KIRI: Informasi Dasar & Kategori --}}
        <div class="eure-card">
            <div class="eure-sec-head">
                <span class="eure-sec-num">1</span>
                <h2 class="eure-sec-title">Informasi Dasar & Kategori</h2>
            </div>

            <div class="eure-field">
                <label for="nama_produk" class="eure-label">Nama Produk <span class="eure-req">*</span></label>
                <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}" placeholder="Contoh: Mona Brown" required class="eure-input">
                <div class="eure-helper">Gunakan nama yang jelas beserta varian warnanya.</div>
            </div>

            <div class="eure-field">
                <label class="eure-label">Kategori Produk <span class="eure-req">*</span></label>
                @php $defaultCatId = old('id_kategori', $categories->first()->id_kategori ?? ''); @endphp
                <input type="hidden" name="id_kategori" id="selectedKategoriInput" value="{{ $defaultCatId }}" required>

                <div class="eure-pills" id="categoryPills">
                    @foreach ($categories as $category)
                        @php $isSelected = (string)$defaultCatId === (string)$category->id_kategori; @endphp
                        <button type="button" data-id="{{ $category->id_kategori }}" class="eure-pill {{ $isSelected ? 'active' : '' }}">
                            <span class="eure-pill-dot"></span>
                            <span>{{ $category->nama_kategori }}</span>
                            <span class="eure-pill-check">✓</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="eure-field">
                <div class="eure-desc-bar">
                    <label for="deskripsi" class="eure-label" style="margin:0;">Deskripsi Produk <span class="eure-req">*</span></label>
                    <button type="button" id="btnTemplateDeskripsi" class="eure-btn-template">+ Gunakan Template Deskripsi</button>
                </div>
                <textarea id="deskripsi" name="deskripsi" rows="8" required placeholder="Tuliskan deskripsi produk, spesifikasi material & desain, serta petunjuk perawatan..." class="eure-textarea">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="eure-two-col">
                <div class="eure-field" style="margin-bottom:0;">
                    <label for="hargaInput" class="eure-label">Harga <span class="eure-req">*</span></label>
                    <div class="eure-price-wrap">
                        <span class="eure-price-prefix">Rp</span>
                        <input type="text" id="hargaInput" name="harga" inputmode="numeric" value="{{ old('harga') }}" placeholder="68.000" required class="eure-input eure-price-input">
                    </div>
                </div>

                <div class="eure-field" style="margin-bottom:0;">
                    <label for="stokInput" class="eure-label">Stok Awal <span class="eure-req">*</span></label>
                    <div class="eure-stepper">
                        <button type="button" id="btnMinusStok">−</button>
                        <input type="number" id="stokInput" name="stok" min="0" value="{{ old('stok', 20) }}" required>
                        <button type="button" id="btnPlusStok">+</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: Foto Produk & Pengaturan --}}
        <div class="eure-col-stack">
            <div class="eure-card">
                <div class="eure-sec-head" style="justify-content:space-between;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <span class="eure-sec-num">2</span>
                        <h2 class="eure-sec-title">Foto Produk</h2>
                    </div>
                    <span id="fotoStatusBadge" style="font-size:11px;font-weight:600;padding:4px 10px;border-radius:999px;background:var(--eure-canvas);color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">Belum dipilih</span>
                </div>

                <div id="dropZone" class="eure-dropzone">
                    <input type="file" id="fotoInput" name="foto" accept="image/png,image/jpeg,image/webp" style="display:none;">

                    <div id="uploadPlaceholder">
                        <div class="eure-upload-icon">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-8m0 0l-3 3m3-3l3 3M4 16.5A4.5 4.5 0 018.5 12H9a5 5 0 019.9-1A3.5 3.5 0 0118.5 18H7a3 3 0 01-3-1.5z"/>
                            </svg>
                        </div>
                        <div style="font-size:14px;font-weight:700;color:var(--eure-ink);">+ Tambah Foto</div>
                        <div style="font-size:12px;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));margin-top:4px;">Klik atau tarik foto ke kotak ini (JPG, PNG, WEBP • Maks 2MB)</div>
                    </div>

                    <div id="previewWrapper" style="display:none;">
                        <img id="previewImage" src="" alt="Preview" class="eure-preview-img">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:10px;font-size:12px;">
                            <span id="fileNameText" style="color:var(--eure-ink);font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:190px;"></span>
                            <button type="button" id="btnRemoveFoto" class="eure-btn-del">Hapus Foto</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="eure-card">
                <label class="eure-toggle-row">
                    <div>
                        <div style="font-size:14px;font-weight:600;color:var(--eure-ink);">Aktifkan di Website</div>
                        <div style="font-size:12px;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">Tampilkan produk langsung di etalase pembeli</div>
                    </div>
                    <span class="eure-switch">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <span class="eure-slider"></span>
                    </span>
                </label>

                <label class="eure-toggle-row">
                    <div>
                        <div style="font-size:14px;font-weight:600;color:var(--eure-ink);">Tampilkan Badge New Arrival</div>
                        <div style="font-size:12px;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">Penyematan pita koleksi rilis terbaru 14 hari</div>
                    </div>
                    <span class="eure-switch">
                        <input type="checkbox" name="is_new_arrival" value="1" checked>
                        <span class="eure-slider"></span>
                    </span>
                </label>

                <label class="eure-toggle-row">
                    <div>
                        <div style="font-size:14px;font-weight:600;color:var(--eure-ink);">Tampilkan Best Seller</div>
                        <div style="font-size:12px;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">Sorot produk pada bagian koleksi terlaris</div>
                    </div>
                    <span class="eure-switch">
                        <input type="checkbox" name="is_best_seller" value="1">
                        <span class="eure-slider"></span>
                    </span>
                </label>
            </div>

            <button type="submit" class="eure-btn-submit">
                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5m0 0l5 5m-5-5v12"/>
                </svg>
                Upload & Terbitkan Produk
            </button>
        </div>
    </form>

    {{-- TABEL DAFTAR PRODUK --}}
    <div class="eure-card" style="padding:0;overflow:hidden;">
        <div class="eure-table-head-bar">
            <div>
                <h2 style="font-size:16px;font-weight:700;margin:0;">Daftar Produk Katalog</h2>
                <p style="font-size:12px;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));margin:3px 0 0;">Kelola foto, harga, status tayang, dan hapus produk.</p>
            </div>
            <input type="search" id="searchProductInput" placeholder="Cari produk atau kategori..." class="eure-input" style="width:240px;height:40px;padding:8px 13px;font-size:13px;border-radius:10px;background:var(--eure-surface);border:1px solid rgba(30,41,59,0.18);">
        </div>

        <div style="overflow-x:auto;">
            <table class="eure-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="productTableBody">
                    @forelse ($products as $product)
                        @php
                            $totalStok = $product->stokPlatform->sum('jumlah_stok') ?: ($product->stok ?? 0);
                            $inisial = strtoupper(substr($product->nama_produk, 0, 2));
                        @endphp
                        <tr>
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
                                        <div style="display:flex;gap:6px;margin-top:3px;">
                                            @if ($product->is_new_arrival)
                                                <span style="font-size:10px;font-weight:600;background:color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));color:var(--eure-brand-navy);padding:2px 6px;border-radius:4px;">New Arrival</span>
                                            @endif
                                            @if ($product->is_best_seller)
                                                <span style="font-size:10px;font-weight:600;background:color-mix(in srgb, var(--eure-channel-shopee) 12%, var(--eure-surface));color:var(--eure-channel-shopee);padding:2px 6px;border-radius:4px;">Best Seller</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td style="color:var(--eure-ink);">{{ $product->kategori->nama_kategori ?? '-' }}</td>
                            <td style="font-weight:600;">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td style="color:var(--eure-ink);">{{ $totalStok }} pcs</td>
                            <td>
                                @if ($product->is_active)
                                    <span class="eure-status-active"><span class="eure-dot-green"></span> Aktif</span>
                                @else
                                    <span class="eure-status-inactive">Nonaktif</span>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <div style="display:inline-flex;gap:8px;">
                                    <button type="button" onclick='openEditModal(@json($product))' class="eure-btn-edit">Edit</button>
                                    <form action="/admin/produk/{{ $product->id_produk }}" method="POST" onsubmit="return confirm('Hapus produk {{ $product->nama_produk }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="eure-btn-del">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:32px;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">Belum ada produk terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL EDIT PRODUK --}}
<div id="editModal" class="eure-modal-backdrop">
    <div class="eure-modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--eure-canvas);padding-bottom:12px;margin-bottom:16px;">
            <h3 style="margin:0;font-size:16px;font-weight:700;">Edit Data & Foto Produk</h3>
            <button type="button" onclick="closeEditModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));">×</button>
        </div>

        <form id="editForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="eure-field">
                <label class="eure-label">Nama Produk</label>
                <input type="text" id="edit_nama" name="nama_produk" required class="eure-input">
            </div>

            <div class="eure-two-col" style="margin-bottom:16px;">
                <div>
                    <label class="eure-label">Kategori</label>
                    <select id="edit_kategori" name="id_kategori" class="eure-select">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id_kategori }}">{{ $category->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="eure-label">Harga (Rp)</label>
                    <input type="number" id="edit_harga" name="harga" required class="eure-input">
                </div>
            </div>

            <div class="eure-field">
                <label class="eure-label">Ganti Foto Produk (Opsional)</label>
                <input type="file" name="foto" accept="image/png,image/jpeg,image/webp" class="eure-input" style="padding:8px;">
            </div>

            <div class="eure-field">
                <label class="eure-label">Deskripsi</label>
                <textarea id="edit_deskripsi" name="deskripsi" rows="4" class="eure-textarea"></textarea>
            </div>

            <div style="display:flex;gap:16px;margin-bottom:18px;font-size:13px;font-weight:600;">
                <label><input type="checkbox" id="edit_active" name="is_active" value="1"> Aktif</label>
                <label><input type="checkbox" id="edit_new" name="is_new_arrival" value="1"> New Arrival</label>
                <label><input type="checkbox" id="edit_best" name="is_best_seller" value="1"> Best Seller</label>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;border-top:1px solid var(--eure-canvas);padding-top:14px;">
                <button type="button" onclick="closeEditModal()" class="eure-btn-edit">Batal</button>
                <button type="submit" class="eure-btn-submit" style="width:auto;padding:9px 18px;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    // 1. Kategori Pill Interaktif
    const catPills = document.querySelectorAll('.eure-pill');
    const selectedKategoriInput = document.getElementById('selectedKategoriInput');
    catPills.forEach(pill => {
        pill.addEventListener('click', () => {
            catPills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            selectedKategoriInput.value = pill.dataset.id;
        });
    });

    // 2. Template Deskripsi Otomatis
    document.getElementById('btnTemplateDeskripsi').addEventListener('click', function () {
        const nama = document.getElementById('nama_produk').value.trim() || 'Nama Produk';
        document.getElementById('deskripsi').value =
`${nama}
Mona Scarves mempersembahkan sentuhan kemewahan bersahaja melalui perpaduan tekstur voal sutra premium yang ringan, jatuh sempurna, dan tidak berdengung di telinga.

Spesifikasi Material & Desain:
• Material: Ultra-soft Breathable Turkish Silk Voal dengan kilau satin lembut.
• Finishing: Double Stitch
• Ukuran Scarf: 180 cm x 70 cm

Petunjuk Perawatan Eksklusif:
• Hand wash only dengan deterjen cair berbahan lembut.
• Hindari perasan kuat; cukup angin-anginkan di tempat teduh.
• Setrika dengan suhu rendah atau gunakan steamer pakaian.`;
        this.textContent = '✓ Template Diterapkan';
        setTimeout(() => { this.textContent = '+ Gunakan Template Deskripsi'; }, 2000);
    });

    // 3. Auto Format Harga & Stepper Stok
    document.getElementById('hargaInput').addEventListener('input', (e) => {
        const angka = e.target.value.replace(/\D/g, '');
        e.target.value = angka ? parseInt(angka, 10).toLocaleString('id-ID') : '';
    });

    const stokInput = document.getElementById('stokInput');
    document.getElementById('btnPlusStok').addEventListener('click', () => {
        stokInput.value = parseInt(stokInput.value || 0, 10) + 1;
    });
    document.getElementById('btnMinusStok').addEventListener('click', () => {
        const val = parseInt(stokInput.value || 0, 10);
        if (val > 0) stokInput.value = val - 1;
    });

    // 4. Drag & Drop + Preview Foto Produk
    const dropZone = document.getElementById('dropZone');
    const fotoInput = document.getElementById('fotoInput');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const previewWrapper = document.getElementById('previewWrapper');
    const previewImage = document.getElementById('previewImage');
    const fileNameText = document.getElementById('fileNameText');
    const fotoStatusBadge = document.getElementById('fotoStatusBadge');

    dropZone.addEventListener('click', (e) => {
        if (e.target.id !== 'btnRemoveFoto') fotoInput.click();
    });
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            fotoInput.files = e.dataTransfer.files;
            showPreview(e.dataTransfer.files[0]);
        }
    });
    fotoInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) showPreview(e.target.files[0]);
    });

    function showPreview(file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.src = e.target.result;
            fileNameText.textContent = file.name;
            uploadPlaceholder.style.display = 'none';
            previewWrapper.style.display = 'block';
            fotoStatusBadge.textContent = 'Siap Diunggah';
            fotoStatusBadge.style.background = 'color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface))';
            fotoStatusBadge.style.color = 'color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface))';
        };
        reader.readAsDataURL(file);
    }

    document.getElementById('btnRemoveFoto').addEventListener('click', (e) => {
        e.stopPropagation();
        fotoInput.value = '';
        previewImage.src = '';
        previewWrapper.style.display = 'none';
        uploadPlaceholder.style.display = 'block';
        fotoStatusBadge.textContent = 'Belum dipilih';
        fotoStatusBadge.style.background = 'var(--eure-canvas)';
        fotoStatusBadge.style.color = 'color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas))';
    });

    // 5. Pencarian Cepat Tabel
    document.getElementById('searchProductInput').addEventListener('input', (e) => {
        const kw = e.target.value.toLowerCase();
        document.querySelectorAll('#productTableBody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(kw) ? '' : 'none';
        });
    });

    // 6. Modal Edit
    const editModal = document.getElementById('editModal');
    function openEditModal(product) {
        document.getElementById('editForm').action = `/admin/produk/${product.id_produk}`;
        document.getElementById('edit_nama').value = product.nama_produk;
        document.getElementById('edit_kategori').value = product.id_kategori;
        document.getElementById('edit_harga').value = parseInt(product.harga, 10);
        document.getElementById('edit_deskripsi').value = product.deskripsi || '';
        document.getElementById('edit_active').checked = Boolean(product.is_active);
        document.getElementById('edit_new').checked = Boolean(product.is_new_arrival);
        document.getElementById('edit_best').checked = Boolean(product.is_best_seller);
        editModal.classList.add('open');
    }
    function closeEditModal() {
        editModal.classList.remove('open');
    }
</script>
@endsection

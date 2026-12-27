@extends('layouts.admin')

@section('content')
@php
    $categoryList = $categories ?? $kategoris ?? $kategori ?? collect();
@endphp

<style>
    .cat-wrap {
        max-width: 1380px;
        margin: 0 auto;
        padding-bottom: 50px;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
        color: var(--eure-ink);
    }

    .cat-wrap * {
        box-sizing: border-box;
    }

    /* Alert Messages */
    .cat-alert {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 18px;
    }
    .cat-alert--success {
        background: color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        border: 1px solid color-mix(in srgb, var(--eure-channel-wa) 12%, var(--eure-surface));
        color: var(--eure-channel-wa);
    }
    .cat-alert--error {
        background: var(--eure-channel-shopee);
        border: 1px solid var(--eure-channel-shopee);
        color: var(--eure-channel-shopee);
    }

    /* 1. Header Card */
    .cat-header {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 24px 28px;
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.03);
        margin-bottom: 20px;
    }

    .cat-header h1 {
        font-size: clamp(20px, 2.2vw, 24px);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--eure-ink);
        margin: 0 0 6px;
        line-height: 1.25;
    }

    .cat-header p {
        font-size: 14px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin: 0;
        line-height: 1.5;
    }

    /* 2. Add Category Card */
    .cat-add-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 22px 26px;
        box-shadow: 0 1px 3px rgba(30, 41, 59, 0.03);
        margin-bottom: 28px;
    }

    .cat-add-head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .cat-add-icon {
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

    .cat-add-title {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0;
    }

    .cat-add-form {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    @media (max-width: 640px) {
        .cat-add-form {
            flex-direction: column;
            align-items: stretch;
        }
    }

    .cat-input {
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

    .cat-input::placeholder {
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    .cat-input:focus {
        background: var(--eure-surface);
        border-color: var(--eure-channel-web);
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.08);
    }

    .cat-btn-primary {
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
        transition: background-color 0.15s ease;
    }

    .cat-btn-primary:hover {
        background: var(--eure-channel-web);
    }

    /* 3. Section Toolbar */
    .cat-section-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 16px;
    }

    .cat-section-title {
        font-size: 16px;
        font-weight: 700;
        letter-spacing: -0.01em;
        color: var(--eure-ink);
        margin: 0;
    }

    .cat-search-wrap {
        position: relative;
        min-width: 260px;
    }

    .cat-search-wrap svg {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        pointer-events: none;
    }

    .cat-search-wrap input {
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

    .cat-search-wrap input:focus {
        border-color: var(--eure-channel-web);
        box-shadow: 0 0 0 3px rgba(30, 41, 59, 0.08);
    }

    /* 4. Category Cards Grid (Proporsional & Sejajar) */
    .cat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    @media (max-width: 1080px) {
        .cat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .cat-grid {
            grid-template-columns: 1fr;
        }
    }

    .cat-card {
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        box-shadow: 0 1px 2px rgba(30, 41, 59, 0.03);
        transition: all 0.18s ease;
    }

    .cat-card:hover {
        border-color: rgba(30, 41, 59, 0.12);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -6px rgba(30, 41, 59, 0.07);
    }

    .cat-card-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .cat-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        color: var(--eure-channel-web);
        border: 1px solid color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .cat-name {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cat-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-shrink: 0;
    }

    .cat-action-btn {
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

    .cat-action-btn--edit:hover {
        background: color-mix(in srgb, var(--eure-channel-web) 12%, var(--eure-surface));
        border-color: color-mix(in srgb, var(--eure-channel-web) 28%, var(--eure-surface));
        color: var(--eure-channel-web);
    }

    .cat-action-btn--delete:hover {
        background: color-mix(in srgb, var(--eure-status-critical) 10%, var(--eure-surface));
        border-color: color-mix(in srgb, var(--eure-status-critical) 28%, var(--eure-surface));
        color: var(--eure-status-critical);
    }

    .cat-empty-box {
        grid-column: 1 / -1;
        background: var(--eure-surface);
        border: 1px dashed rgba(30, 41, 59, 0.12);
        border-radius: 14px;
        padding: 36px 20px;
        text-align: center;
        font-size: 13.5px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
    }

    /* Edit Modal */
    .cat-modal-backdrop {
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

    .cat-modal-backdrop.is-open {
        display: flex;
    }

    .cat-modal {
        width: 100%;
        max-width: 430px;
        background: var(--eure-surface);
        border: 1px solid rgba(30, 41, 59, 0.12);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 20px 35px -10px rgba(30, 41, 59, 0.18);
    }

    .cat-modal h3 {
        font-size: 17px;
        font-weight: 700;
        color: var(--eure-ink);
        margin: 0 0 6px;
    }

    .cat-modal p {
        font-size: 13px;
        color: color-mix(in srgb, var(--eure-ink) 68%, var(--eure-canvas));
        margin: 0 0 18px;
    }

    .cat-modal-label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--eure-ink);
        margin-bottom: 7px;
    }

    .cat-modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .cat-btn-cancel {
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

    .cat-btn-cancel:hover {
        background: var(--eure-canvas);
        color: var(--eure-ink);
    }
</style>

<div class="cat-wrap">
    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="cat-alert cat-alert--success">
            <span>✓ {{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    @if(session('error'))
        <div class="cat-alert cat-alert--error">
            <span>⚠ {{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    @if($errors->any())
        <div class="cat-alert cat-alert--error">
            <span>⚠ {{ $errors->first() }}</span>
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:700;cursor:pointer;color:inherit;">×</button>
        </div>
    @endif

    {{-- 1. Header Card --}}
    <header class="cat-header">
        <h1>Manajemen Kategori</h1>
        <p>Kelola kelompok kategori produk Eure agar struktur etalase rapi dan mudah dicari.</p>
    </header>

    {{-- 2. Tambah Kategori Baru --}}
    <section class="cat-add-card">
        <div class="cat-add-head">
            <span class="cat-add-icon">+</span>
            <h2 class="cat-add-title">Tambah Kategori Baru</h2>
        </div>

        <form action="{{ url('/admin/kategori') }}" method="POST" class="cat-add-form">
            @csrf
            <input
                type="text"
                name="nama_kategori"
                value="{{ old('nama_kategori') }}"
                placeholder="Masukkan nama kategori baru (contoh: Pashmina Silk, Inner Hijab)..."
                required
                class="cat-input"
                autocomplete="off"
            >
            <button type="submit" class="cat-btn-primary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Tambah Kategori</span>
            </button>
        </form>
    </section>

    {{-- 3. Daftar Kategori --}}
    <section>
        <div class="cat-section-head">
            <h2 class="cat-section-title">Daftar Kategori</h2>

            <div class="cat-search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="search" id="categorySearchInput" placeholder="Cari kategori..." autocomplete="off">
            </div>
        </div>

        <div class="cat-grid" id="categoryCardsGrid">
            @forelse($categoryList as $category)
                @php
                    $catId = $category->id_kategori ?? $category->id;
                    $catName = $category->nama_kategori ?? $category->nama ?? 'Kategori';
                @endphp

                <article class="cat-card category-item-card" data-name="{{ strtolower($catName) }}">
                    <div class="cat-card-left">
                        <div class="cat-icon-box">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                                <line x1="7" y1="7" x2="7.01" y2="7"></line>
                            </svg>
                        </div>

                        <h3 class="cat-name">{{ $catName }}</h3>
                    </div>

                    <div class="cat-actions">
                        <button
                            type="button"
                            class="cat-action-btn cat-action-btn--edit"
                            title="Edit Kategori"
                            onclick="openEditCategoryModal('{{ $catId }}', '{{ addslashes($catName) }}')"
                        >
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                        </button>

                        <form action="{{ url('/admin/kategori/' . $catId) }}" method="POST" style="margin:0;" onsubmit="return confirm('Hapus kategori {{ addslashes($catName) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cat-action-btn cat-action-btn--delete" title="Hapus Kategori">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="cat-empty-box">
                    Belum ada kategori produk yang terdaftar.
                </div>
            @endforelse

            <div id="categoryEmptySearch" class="cat-empty-box" style="display: none;">
                Tidak ada kategori yang sesuai dengan kata kunci pencarian.
            </div>
        </div>
    </section>
</div>

{{-- Modal Edit Nama Kategori --}}
<div id="editCategoryModal" class="cat-modal-backdrop" onclick="if(event.target === this) closeEditCategoryModal()">
    <div class="cat-modal">
        <h3>Edit Kategori Produk</h3>
        <p>Perbarui nama kelompok kategori produk pada etalase.</p>

        <form id="editCategoryForm" method="POST">
            @csrf
            @method('PUT')
            <label for="editCategoryNameInput" class="cat-modal-label">Nama Kategori</label>
            <input type="text" id="editCategoryNameInput" name="nama_kategori" required class="cat-input" style="width:100%;">

            <div class="cat-modal-footer">
                <button type="button" class="cat-btn-cancel" onclick="closeEditCategoryModal()">Batal</button>
                <button type="submit" class="cat-btn-primary" style="height:40px;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    const categorySearchInput = document.getElementById('categorySearchInput');
    const categoryCards = document.querySelectorAll('.category-item-card');
    const categoryEmptySearch = document.getElementById('categoryEmptySearch');

    categorySearchInput?.addEventListener('input', function () {
        const keyword = this.value.trim().toLowerCase();
        let visible = 0;

        categoryCards.forEach(card => {
            const match = !keyword || (card.getAttribute('data-name') || '').includes(keyword);
            card.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        if (categoryEmptySearch) {
            categoryEmptySearch.style.display = (visible === 0 && categoryCards.length > 0) ? '' : 'none';
        }
    });

    function openEditCategoryModal(id, currentName) {
        const modal = document.getElementById('editCategoryModal');
        const form = document.getElementById('editCategoryForm');
        const input = document.getElementById('editCategoryNameInput');

        form.action = '/admin/kategori/' + id;
        input.value = currentName;
        modal.classList.add('is-open');
        setTimeout(() => input.focus(), 50);
    }

    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal').classList.remove('is-open');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeEditCategoryModal();
    });
</script>
@endsection

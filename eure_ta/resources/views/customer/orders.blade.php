@extends('layouts.customer')

@section('title', 'Riwayat Pesanan | EURE')

@section('content')
@php
    $customer = Auth::guard('web')->user();
    $isDemoQris = (bool) config('qris.demo');
    $qrisImageUrl = asset(config('qris.image'));

    $statusTabs = [
        'all' => 'Semua',
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];
    $statusLabels = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];
    $statusBadgeClasses = [
        'menunggu_pembayaran' => 'status-unpaid',
        'diproses' => 'status-processing',
        'dikirim' => 'status-shipped',
        'selesai' => 'status-completed',
        'dibatalkan' => 'status-cancelled',
    ];

    $ordersPayload = $orders->map(function ($order) use ($statusLabels) {
        $subtotal = max(0, (int) $order->total_harga - (int) $order->ongkos_kirim);
        $paymentMethod = $order->pembayaran?->metode_pembayaran ?? 'QRIS Instant';
        $isBca = str_contains(strtolower($paymentMethod), 'bca') || str_contains(strtolower($paymentMethod), 'virtual');
        $createdLabel = $order->created_at?->locale('id')->translatedFormat('d F Y') ?? '-';
        $createdTime = $order->created_at?->locale('id')->translatedFormat('d M Y, H:i') ?? '-';
        $updatedTime = $order->updated_at?->locale('id')->translatedFormat('d M Y, H:i') ?? $createdTime;
        $paidTime = $order->pembayaran?->tanggal_pembayaran
            ? \Illuminate\Support\Carbon::parse($order->pembayaran->tanggal_pembayaran)->locale('id')->translatedFormat('d M Y, H:i')
            : '';

        return [
            'code' => $order->kode_pesanan,
            'encoded_code' => rawurlencode($order->kode_pesanan),
            'status_key' => $order->status_pesanan,
            'status_label' => $statusLabels[$order->status_pesanan] ?? ucfirst(str_replace('_', ' ', (string) $order->status_pesanan)),
            'date' => $createdLabel,
            'created_time' => $createdTime,
            'updated_time' => $updatedTime,
            'paid_time' => $paidTime,
            'payment_method' => $paymentMethod,
            'payment_short' => $isBca ? 'BCA' : 'QRIS',
            'payment_url' => url('/pembayaran/' . rawurlencode($order->kode_pesanan)),
            'detail_url' => url('/pesanan-saya/' . rawurlencode($order->kode_pesanan)),
            'recipient_name' => $order->nama_penerima ?: ($order->pelanggan?->nama ?? '-'),
            'phone' => $order->no_hp_penerima ?: ($order->pelanggan?->no_hp ?? '-'),
            'address' => $order->alamat_pengiriman ?: '-',
            'courier' => $order->kurir ?: 'J&T Express',
            'tracking_no' => $order->no_resi ?: '',
            'subtotal' => $subtotal,
            'shipping_fee' => (int) $order->ongkos_kirim,
            'total' => (int) $order->total_harga,
            'items' => $order->detailPesanan->map(function ($detail) {
                $photo = ltrim($detail->produk->foto ?? '', '/');
                if (!$photo || $photo === 'images/products/hijab-cokelat.png') {
                    $photo = 'images/products/eure-brown.jpg';
                }
                return [
                    'id' => (int) $detail->id_produk,
                    'name' => $detail->produk?->nama_produk ?? 'Produk EURE',
                    'category' => $detail->produk?->kategori?->nama_kategori ?? '',
                    'price' => (int) $detail->harga_satuan,
                    'qty' => max(1, (int) $detail->jumlah),
                    'image' => asset($photo),
                ];
            })->values()->all(),
        ];
    })->values()->all();
@endphp

<section aria-labelledby="ordersPageTitle">
    <div class="collection-header" style="padding-bottom: 10px;">
        <h1 class="section-title" id="ordersPageTitle">profile</h1>
    </div>

    <div class="profile-layout">
        @include('customer.partials.profile-sidebar', [
            'customer' => $customer,
            'activeTab' => 'orders',
            'orderCount' => $orders->count(),
        ])

        <div class="profile-panel">
            <h2 class="profile-panel-title">Riwayat Pesanan Saya</h2>
            <p class="profile-panel-sub">Pantau perkembangan pesanan dan proses pengiriman Anda</p>

            <div class="order-tabs" role="tablist" aria-label="Filter status pesanan">
                @foreach($statusTabs as $statusKey => $statusLabel)
                    <button
                        type="button"
                        class="order-tab {{ $statusKey === 'all' ? 'active' : '' }}"
                        data-order-filter="{{ $statusKey }}"
                        role="tab"
                        aria-selected="{{ $statusKey === 'all' ? 'true' : 'false' }}"
                        onclick="setOrderFilter('{{ $statusKey }}')"
                    >
                        {{ $statusLabel }}
                    </button>
                @endforeach
            </div>

            <div id="profOrdersList">
                @forelse($orders as $order)
                    @php
                        $status = $order->status_pesanan;
                        $statusLabel = $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status));
                        $badgeClass = $statusBadgeClasses[$status] ?? 'status-processing';
                        $paymentMethod = $order->pembayaran?->metode_pembayaran ?? 'QRIS Instant';
                        $paymentShort = str_contains(strtolower($paymentMethod), 'bca') || str_contains(strtolower($paymentMethod), 'virtual') ? 'BCA' : 'QRIS';
                    @endphp
                    <article class="order-card" data-order-card="{{ $order->kode_pesanan }}" data-order-status="{{ $status }}">
                        <header class="order-card-head">
                            <div class="order-head-meta">
                                <time datetime="{{ $order->created_at?->toISOString() }}">
                                    {{ $order->created_at?->locale('id')->translatedFormat('d F Y') }}
                                </time>
                                <span aria-hidden="true">&bull;</span>
                                <span>ID Pesanan <span class="order-code">{{ $order->kode_pesanan }}</span></span>
                            </div>
                            <span class="order-status-badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                        </header>

                        <div class="order-items-list">
                            @foreach($order->detailPesanan as $detail)
                                @php
                                    $productPhoto = ltrim($detail->produk->foto ?? '', '/');
                                    if (!$productPhoto || $productPhoto === 'images/products/hijab-cokelat.png') {
                                        $productPhoto = 'images/products/eure-brown.jpg';
                                    }
                                    $quantity = max(1, (int) $detail->jumlah);
                                    $lineTotal = (int) $detail->harga_satuan * $quantity;
                                @endphp
                                <div class="order-item-row">
                                    <div class="order-item-thumb">
                                        <img
                                            src="{{ asset($productPhoto) }}"
                                            alt="{{ $detail->produk?->nama_produk ?? 'Produk EURE' }}"
                                            width="68"
                                            height="78"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    </div>
                                    <div class="order-item-info">
                                        <div class="order-item-name">{{ $detail->produk?->nama_produk ?? 'Produk EURE' }}</div>
                                        <div class="order-item-meta">{{ $quantity }} &times; Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }},00</div>
                                    </div>
                                    <div class="order-item-subtotal">Rp {{ number_format($lineTotal, 0, ',', '.') }},00</div>
                                </div>
                            @endforeach
                        </div>

                        <footer class="order-card-foot">
                            <div class="order-courier">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 6h11v10H3z"/>
                                    <path d="M14 9h4l3 3v4h-7z"/>
                                    <circle cx="7.5" cy="17.5" r="1.8"/>
                                    <circle cx="17.5" cy="17.5" r="1.8"/>
                                </svg>
                                <div>
                                    @if($status === 'menunggu_pembayaran')
                                        <span>{{ $paymentShort }} &bull; Menunggu pembayaran</span>
                                    @elseif($status === 'dikirim' || $status === 'selesai')
                                        <strong>{{ $order->kurir ?: 'J&T Express' }}</strong>
                                        @if($order->no_resi)
                                            <span>&bull; Resi {{ $order->no_resi }}</span>
                                        @endif
                                    @elseif($status === 'dibatalkan')
                                        <span>Pesanan telah dibatalkan</span>
                                    @else
                                        <strong>{{ $order->kurir ?: 'J&T Express' }}</strong>
                                    @endif
                                </div>
                            </div>

                            <div class="order-foot-right">
                                <div class="order-total-stack">
                                    <span class="order-total-label">Total Belanja</span>
                                    <span class="order-total-val">Rp {{ number_format($order->total_harga, 0, ',', '.') }},00</span>
                                </div>

                                <div class="order-actions">
                                    @if($status === 'menunggu_pembayaran')
                                        <button type="button" class="btn-order-outline" onclick='openOrderDetail(@json($order->kode_pesanan))'>Lihat Rincian</button>
                                        <button type="button" class="btn-order-primary" onclick='openPaymentModal(@json($order->kode_pesanan))'>Bayar Sekarang</button>
                                    @elseif($status === 'dikirim')
                                        <button type="button" class="btn-order-outline" onclick='openOrderDetail(@json($order->kode_pesanan))'>Lihat Rincian</button>
                                        <button type="button" class="btn-order-primary" onclick='openReceiveConfirm(@json($order->kode_pesanan))'>Pesanan Diterima</button>
                                    @else
                                        <button type="button" class="btn-order-dark" onclick='openOrderDetail(@json($order->kode_pesanan))'>Lihat Rincian</button>
                                    @endif
                                </div>
                            </div>
                        </footer>
                    </article>
                @empty
                    <div class="state-empty" style="padding: 56px 16px;">
                        <h2>No orders yet</h2>
                        <p>Pesanan yang Anda buat akan tercatat di halaman ini.</p>
                        <a href="/katalog?koleksi=new-arrival" class="btn-blush" style="max-width: 220px;">Shop Collection</a>
                    </div>
                @endforelse
            </div>

            <div class="state-empty hidden" id="ordersNoResults" style="padding: 48px 16px;">
                <h2 style="font-size: 28px;">Belum ada pesanan</h2>
                <p id="ordersNoResultsText">Tidak ada pesanan dengan status ini saat ini.</p>
            </div>
        </div>
    </div>
</section>

<!-- ORDER PAYMENT MODAL (for Unpaid Orders - Preserves Real EURE QRIS Image) -->
<div id="paymentModalOverlay" class="modal-backdrop" onclick="if(event.target===this) closePaymentModal()">
    <div class="simple-dialog" role="dialog" aria-modal="true" aria-labelledby="pmModalTitle">
        <button type="button" class="modal-close" onclick="closePaymentModal()" aria-label="Close">&times;</button>
        <h3 class="dialog-title" id="pmModalTitle">Selesaikan Pembayaran</h3>
        <p class="dialog-sub" id="pmOrderMeta">ID Pesanan</p>

        <div class="summary-strip">
            <div>
                <div style="font-size:10px;letter-spacing:0.1em;text-transform:uppercase;color:var(--muted);">Total Tagihan</div>
                <div style="font-size:11.5px;color:var(--muted);margin-top:2px;">Batas pembayaran 1x24 jam</div>
            </div>
            <strong id="pmTotalAmount">Rp 0,00</strong>
        </div>

        <p style="font-size:11px;font-weight:500;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-deep);">Pilih Metode Pembayaran</p>
        <div class="pay-options">
            <button type="button" class="pay-option selected" id="pmPayQris" onclick="selectOrderPaymentMethod('QRIS')">
                <strong>QRIS</strong>
                <span>Semua bank &amp; e-wallet</span>
            </button>
            <button type="button" class="pay-option" id="pmPayBca" onclick="selectOrderPaymentMethod('BCA')">
                <strong>BCA</strong>
                <span>Transfer / Virtual Account</span>
            </button>
        </div>

        <div id="pmInstructionBox" class="pay-detail-box"></div>

        <div style="display:flex;flex-direction:column;gap:8px;">
            <button type="button" id="pmConfirmBtn" class="btn-wine" style="border-radius:3px;" onclick="confirmOrderPayment()">Konfirmasi Saya Sudah Bayar</button>
            <button type="button" class="btn-order-outline" style="width:100%;padding:12px;" onclick="closePaymentModal()">Bayar Nanti</button>
        </div>
    </div>
</div>

<!-- ORDER DETAIL MODAL -->
<div id="orderDetailOverlay" class="modal-backdrop" onclick="if(event.target===this) closeOrderDetail()">
    <div class="simple-dialog wide" role="dialog" aria-modal="true" aria-label="Rincian Pesanan">
        <button type="button" class="modal-close" onclick="closeOrderDetail()" aria-label="Close">&times;</button>
        <div id="orderDetailContent"></div>
    </div>
</div>

<!-- CONFIRM RECEIVED MODAL -->
<div id="receiveConfirmOverlay" class="modal-backdrop" onclick="if(event.target===this) closeReceiveConfirm()">
    <div class="simple-dialog" style="max-width:440px;text-align:center;" role="dialog" aria-modal="true" aria-labelledby="rcModalTitle">
        <button type="button" class="modal-close" onclick="closeReceiveConfirm()" aria-label="Close">&times;</button>
        <h3 class="dialog-title" id="rcModalTitle">Pesanan Diterima?</h3>
        <p class="dialog-sub" id="rcOrderText" style="line-height:1.65;margin-top:8px;">Pastikan seluruh produk sudah diterima dalam kondisi baik sebelum menyelesaikan pesanan.</p>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px;">
            <button type="button" class="btn-order-outline" onclick="closeReceiveConfirm()">Batal</button>
            <button type="button" id="rcConfirmBtn" class="btn-order-primary" style="padding:12px 16px;" onclick="confirmOrderReceived()">Ya, Sudah Diterima</button>
        </div>
    </div>
</div>

<script>
    (() => {
        const ORDERS_DATA = @json($ordersPayload);
        const IS_DEMO_QRIS = @json($isDemoQris);
        const QRIS_IMAGE_URL = @json($qrisImageUrl);

        let activeOrderCode = null;
        let activePaymentMethod = 'QRIS';
        let cancelConfirmOpen = false;

        const escapeHtml = (str) => String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');

        const formatIDR = (val) => window.EURE.formatIDR(val);

        const getStatusClass = (key) => {
            if (key === 'menunggu_pembayaran') return 'status-unpaid';
            if (key === 'diproses') return 'status-processing';
            if (key === 'dikirim') return 'status-shipped';
            if (key === 'selesai') return 'status-completed';
            if (key === 'dibatalkan') return 'status-cancelled';
            return 'status-processing';
        };

        const findOrder = (code) => ORDERS_DATA.find((o) => o.code === code) || null;

        window.setOrderFilter = (filterKey) => {
            const tabs = document.querySelectorAll('.order-tab');
            const cards = document.querySelectorAll('[data-order-card]');
            const emptyBox = document.getElementById('ordersNoResults');
            const emptyText = document.getElementById('ordersNoResultsText');
            let visible = 0;

            tabs.forEach((btn) => {
                const active = btn.getAttribute('data-order-filter') === filterKey;
                btn.classList.toggle('active', active);
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
            });

            cards.forEach((card) => {
                const show = filterKey === 'all' || card.getAttribute('data-order-status') === filterKey;
                card.classList.toggle('hidden', !show);
                if (show) visible += 1;
            });

            if (emptyBox) {
                const showEmpty = cards.length > 0 && visible === 0;
                emptyBox.classList.toggle('hidden', !showEmpty);
                if (showEmpty && emptyText) {
                    const activeLabel = document.querySelector(`.order-tab[data-order-filter="${filterKey}"]`)?.textContent?.trim() || filterKey;
                    emptyText.innerHTML = `Tidak ada pesanan dengan status <strong>${escapeHtml(activeLabel)}</strong> saat ini.`;
                }
            }
        };

        // ---------- ORDER DETAIL MODAL ----------
        window.openOrderDetail = (code) => {
            const o = findOrder(code);
            if (!o) return;
            activeOrderCode = code;
            cancelConfirmOpen = false;
            renderOrderDetailModal(o);
            document.getElementById('orderDetailOverlay')?.classList.add('open');
        };

        window.closeOrderDetail = () => {
            cancelConfirmOpen = false;
            document.getElementById('orderDetailOverlay')?.classList.remove('open');
        };

        const renderOrderDetailModal = (o) => {
            const statusSteps = [
                { title: 'Pesanan Dibuat', time: o.created_time },
                { title: 'Diproses', time: o.paid_time || (o.status_key !== 'menunggu_pembayaran' ? o.updated_time : '') },
                { title: 'Dikirim', time: (o.status_key === 'dikirim' || o.status_key === 'selesai') ? o.updated_time : '' },
                { title: 'Selesai', time: o.status_key === 'selesai' ? o.updated_time : '' },
            ];
            const stageMap = {
                menunggu_pembayaran: 0,
                diproses: 1,
                dikirim: 2,
                selesai: 3,
            };
            const badgeCls = getStatusClass(o.status_key);

            let trackingBlock = '';
            if (o.status_key === 'dibatalkan') {
                trackingBlock = `
                    <div class="cancel-banner">
                        <strong>Pesanan Dibatalkan</strong>
                        <div style="margin-top:4px;">Pesanan ini telah dibatalkan (${escapeHtml(o.updated_time)}).</div>
                    </div>`;
            } else {
                const currentIdx = stageMap[o.status_key] ?? 0;
                trackingBlock = `
                    <div class="order-stepper" aria-label="Status pesanan">
                        ${statusSteps.map((st, idx) => {
                            const isDone = idx < currentIdx || (o.status_key === 'selesai' && idx === 3);
                            const isCurr = idx === currentIdx && o.status_key !== 'selesai';
                            return `
                                <div class="step-item ${isDone ? 'done' : ''} ${isCurr ? 'current' : ''}">
                                    <div class="step-dot">${isDone ? '&#10003;' : idx + 1}</div>
                                    <div class="step-title">${st.title}</div>
                                    ${st.time ? `<div class="step-time">${escapeHtml(st.time)}</div>` : ''}
                                </div>`;
                        }).join('')}
                    </div>`;
            }

            const trackingRow = o.tracking_no
                ? `<dt>No. Resi</dt><dd>${escapeHtml(o.tracking_no)} <button type="button" class="copy-link" style="margin-left:8px;" onclick="copyText('${escapeHtml(o.tracking_no)}')">Salin</button></dd>`
                : `<dt>No. Resi</dt><dd style="color:var(--muted);font-weight:400;">Belum tersedia</dd>`;

            let footerActions = `<button type="button" class="btn-order-outline" onclick="closeOrderDetail()">Tutup</button>`;
            let extraBlock = '';

            if (o.status_key === 'menunggu_pembayaran') {
                footerActions = `
                    <button type="button" class="btn-order-danger" onclick="toggleCancelConfirm(true)">Batalkan Pesanan</button>
                    <button type="button" class="btn-order-primary" onclick='openPaymentModal(${JSON.stringify(o.code)})'>Bayar Sekarang</button>
                `;
                if (cancelConfirmOpen) {
                    extraBlock = `
                        <div class="inline-confirm-box">
                            <strong>Batalkan pesanan ${escapeHtml(o.code)}?</strong>
                            <p style="margin-top:4px;">Tindakan ini akan mengubah status pesanan menjadi Dibatalkan dan mengembalikan stok produk.</p>
                            <div class="inline-confirm-actions">
                                <button type="button" class="btn-order-outline" style="padding:8px 14px;" onclick="toggleCancelConfirm(false)">Tidak</button>
                                <button type="button" id="confirmCancelOrderBtn" class="btn-order-primary" style="padding:8px 14px;" onclick='cancelOrder(${JSON.stringify(o.code)})'>Ya, Batalkan</button>
                            </div>
                        </div>`;
                }
            } else if (o.status_key === 'dikirim') {
                footerActions = `
                    <button type="button" class="btn-order-outline" onclick="closeOrderDetail()">Tutup</button>
                    <button type="button" class="btn-order-primary" onclick='openReceiveConfirm(${JSON.stringify(o.code)})'>Pesanan Diterima</button>
                `;
            } else if (o.status_key === 'selesai' || o.status_key === 'dibatalkan') {
                footerActions = `
                    <button type="button" class="btn-order-outline" onclick="closeOrderDetail()">Tutup</button>
                    <button type="button" class="btn-order-dark" onclick='reorderItems(${JSON.stringify(o.code)})'>Pesan Lagi</button>
                `;
            }

            document.getElementById('orderDetailContent').innerHTML = `
                <div class="detail-head">
                    <div>
                        <h3 class="dialog-title" style="margin-bottom:2px;">Rincian Pesanan</h3>
                        <div style="font-size:12.5px;color:var(--muted);">ID Pesanan <strong style="color:var(--ink-deep);">${escapeHtml(o.code)}</strong> &bull; ${escapeHtml(o.date)}</div>
                    </div>
                    <span class="order-status-badge ${badgeCls}">${escapeHtml(o.status_label)}</span>
                </div>

                ${trackingBlock}

                <div class="detail-box">
                    <div class="detail-box-title">Informasi Pengiriman</div>
                    <dl class="detail-grid">
                        <dt>Penerima</dt><dd>${escapeHtml(o.recipient_name)}</dd>
                        <dt>WhatsApp</dt><dd>${escapeHtml(o.phone)}</dd>
                        <dt>Alamat</dt><dd>${escapeHtml(o.address)}</dd>
                        <dt>Kurir</dt><dd>${escapeHtml(o.courier)}</dd>
                        ${trackingRow}
                    </dl>
                </div>

                <div class="detail-box">
                    <div class="detail-box-title">Produk Dipesan (${o.items.length})</div>
                    <div style="display:flex;flex-direction:column;gap:12px;">
                        ${o.items.map((it) => `
                            <div class="order-item-row">
                                <div class="order-item-thumb" style="width:56px;height:66px;">
                                    <img src="${escapeHtml(it.image)}" alt="${escapeHtml(it.name)}" width="56" height="66" loading="lazy">
                                </div>
                                <div class="order-item-info">
                                    <div class="order-item-name" style="font-size:16px;">${escapeHtml(it.name)}</div>
                                    <div class="order-item-meta">${it.category ? escapeHtml(it.category) + ' &bull; ' : ''}${it.qty} &times; ${formatIDR(it.price)}</div>
                                </div>
                                <div class="order-item-subtotal">${formatIDR(it.price * it.qty)}</div>
                            </div>
                        `).join('')}
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-box-title">Rincian Pembayaran</div>
                    <div class="detail-summary-row">
                        <span>Metode Pembayaran</span>
                        <span style="color:var(--ink-deep);font-weight:500;">${escapeHtml(o.payment_method)}</span>
                    </div>
                    <div class="detail-summary-row">
                        <span>Subtotal Produk</span>
                        <span style="font-variant-numeric:tabular-nums;">${formatIDR(o.subtotal)}</span>
                    </div>
                    <div class="detail-summary-row">
                        <span>Ongkos Kirim (${escapeHtml(o.courier)})</span>
                        <span style="font-variant-numeric:tabular-nums;">${o.shipping_fee === 0 ? 'Gratis' : formatIDR(o.shipping_fee)}</span>
                    </div>
                    <div class="detail-summary-row total">
                        <span>Total Belanja</span>
                        <span>${formatIDR(o.total)}</span>
                    </div>
                </div>

                <div class="detail-modal-actions">${footerActions}</div>
                ${extraBlock}
            `;
        };

        window.toggleCancelConfirm = (show) => {
            cancelConfirmOpen = show;
            const o = findOrder(activeOrderCode);
            if (o) renderOrderDetailModal(o);
        };

        window.cancelOrder = async (code) => {
            const o = findOrder(code);
            if (!o) return;
            const btn = document.getElementById('confirmCancelOrderBtn');
            if (btn) btn.disabled = true;

            const { ok, data } = await window.EURE.jsonFetch(`/pesanan-saya/${o.encoded_code}/batal`, {
                method: 'POST',
            });
            if (!ok || !data.ok) {
                if (btn) btn.disabled = false;
                window.EURE.showToast(data.message || 'Gagal membatalkan pesanan');
                return;
            }
            window.EURE.showToast(data.message || `Pesanan ${o.code} dibatalkan`);
            window.setTimeout(() => window.location.reload(), 450);
        };

        // ---------- ORDER PAYMENT MODAL (Real EURE QRIS Barcode) ----------
        window.openPaymentModal = (code) => {
            const o = findOrder(code);
            if (!o || o.status_key !== 'menunggu_pembayaran') return;
            activeOrderCode = code;
            activePaymentMethod = o.payment_short === 'BCA' ? 'BCA' : 'QRIS';
            document.getElementById('pmOrderMeta').textContent = `ID Pesanan ${o.code} | ${o.date}`;
            document.getElementById('pmTotalAmount').textContent = formatIDR(o.total);
            selectOrderPaymentMethod(activePaymentMethod);
            closeOrderDetail();
            document.getElementById('paymentModalOverlay')?.classList.add('open');
        };

        window.closePaymentModal = () => {
            document.getElementById('paymentModalOverlay')?.classList.remove('open');
        };

        window.selectOrderPaymentMethod = (method) => {
            activePaymentMethod = method;
            document.getElementById('pmPayQris')?.classList.toggle('selected', method === 'QRIS');
            document.getElementById('pmPayBca')?.classList.toggle('selected', method === 'BCA');
            const box = document.getElementById('pmInstructionBox');
            if (!box) return;
            if (method === 'QRIS') {
                box.innerHTML = `
                    <div style="text-align:center;">
                        <img src="${escapeHtml(QRIS_IMAGE_URL)}" alt="QRIS EURE" width="312" height="355" class="qr-real-img">
                        <strong style="font-size:11.5px;letter-spacing:0.06em;text-transform:uppercase;">QRIS EURE Official</strong>
                        <p style="margin-top:4px;color:var(--muted);font-size:11.5px;line-height:1.55;">
                            Scan kode QR menggunakan aplikasi mobile banking atau e-wallet berlogo QRIS.
                        </p>
                    </div>`;
            } else {
                box.innerHTML = `
                    <strong style="font-size:11.5px;letter-spacing:0.06em;text-transform:uppercase;">Transfer / Virtual Account BCA</strong>
                    <div class="va-number">80777 0812 3456 7890</div>
                    <p style="color:var(--muted);font-size:11.5px;margin-bottom:8px;">a.n. EURE Official (myBCA, BCA mobile, KlikBCA, ATM BCA)</p>
                    <button type="button" class="copy-link" onclick="copyText('80777081234567890')">Salin nomor rekening / VA</button>`;
            }
        };

        window.confirmOrderPayment = async () => {
            const o = findOrder(activeOrderCode);
            if (!o) return;
            if (!IS_DEMO_QRIS) {
                window.location.href = o.payment_url;
                return;
            }
            const btn = document.getElementById('pmConfirmBtn');
            if (btn) btn.disabled = true;

            const metode = activePaymentMethod === 'BCA' ? 'Transfer Virtual Account BCA' : 'QRIS Instant';
            const { ok, data } = await window.EURE.jsonFetch(`/pembayaran/${o.encoded_code}/konfirmasi-demo`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ metode_pembayaran: metode }),
            });
            if (!ok || !data.ok) {
                if (btn) btn.disabled = false;
                window.EURE.showToast(data.message || 'Gagal mengonfirmasi pembayaran');
                return;
            }
            closePaymentModal();
            window.EURE.showToast(data.message || `Pembayaran ${o.code} diterima. Pesanan sedang diproses.`);
            window.setTimeout(() => window.location.reload(), 450);
        };

        // ---------- CONFIRM RECEIVED MODAL ----------
        window.openReceiveConfirm = (code) => {
            const o = findOrder(code);
            if (!o || o.status_key !== 'dikirim') return;
            activeOrderCode = code;
            document.getElementById('rcOrderText').textContent =
                `Pastikan seluruh produk pada pesanan ${o.code} telah Anda terima dalam kondisi baik sebelum menyelesaikan pesanan.`;
            closeOrderDetail();
            document.getElementById('receiveConfirmOverlay')?.classList.add('open');
        };

        window.closeReceiveConfirm = () => {
            document.getElementById('receiveConfirmOverlay')?.classList.remove('open');
        };

        window.confirmOrderReceived = async () => {
            const o = findOrder(activeOrderCode);
            if (!o) return;
            const btn = document.getElementById('rcConfirmBtn');
            if (btn) btn.disabled = true;

            const { ok, data } = await window.EURE.jsonFetch(`/pesanan-saya/${o.encoded_code}/terima`, {
                method: 'POST',
            });
            if (!ok || !data.ok) {
                if (btn) btn.disabled = false;
                window.EURE.showToast(data.message || 'Gagal menyelesaikan pesanan');
                return;
            }
            closeReceiveConfirm();
            window.EURE.showToast(data.message || `Terima kasih! Pesanan ${o.code} telah selesai.`);
            window.setTimeout(() => window.location.reload(), 450);
        };

        // ---------- REORDER ----------
        window.reorderItems = async (code) => {
            const o = findOrder(code);
            if (!o || !o.items.length) return;
            let added = 0;
            for (const item of o.items) {
                const ok = await window.EURE.addProductToCart(item.id, item.qty);
                if (ok) added += 1;
            }
            if (added === 0) {
                window.EURE.showToast('Maaf, stok produk pada pesanan ini sedang habis');
                return;
            }
            closeOrderDetail();
            openCart();
            window.EURE.showToast(`${added} produk dimasukkan kembali ke keranjang`);
        };
    })();
</script>
@endsection

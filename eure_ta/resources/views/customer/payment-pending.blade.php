@extends('layouts.customer')

@section('title', 'Pembayaran ' . $order->kode_pesanan . ' | EURE')

@section('content')
@php
    $payment = $order->pembayaran;
    $paymentStatus = $payment?->status_pembayaran ?? 'pending';
    $paymentMethod = $payment?->metode_pembayaran ?? 'QRIS Instant';
    $canOpenSnap = $paymentStatus === 'pending'
        && filled($payment?->snap_token)
        && !str_starts_with($payment->snap_token, 'mock-snap-token-')
        && $isPaymentConfigured;
    $isDemoQris = $isDemoQris && $paymentStatus === 'pending';
    $snapScriptUrl = config('midtrans.is_production')
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';

    $statusLabels = [
        'pending' => 'Menunggu Pembayaran',
        'paid' => 'Pembayaran Berhasil',
        'expired' => 'Pembayaran Kedaluwarsa',
        'failed' => 'Pembayaran Gagal',
    ];
    $statusClasses = [
        'pending' => 'status-unpaid',
        'paid' => 'status-completed',
        'expired' => 'status-cancelled',
        'failed' => 'status-cancelled',
    ];
    $subtotal = max(0, $order->total_harga - $order->ongkos_kirim);
    $totalQty = $order->detailPesanan->sum('jumlah');
    $deadlineIso = optional($order->created_at)?->copy()->addHours(24)->toIso8601String()
        ?? now()->addHours(24)->toIso8601String();
    $orderDate = optional($order->created_at)?->locale('id')->translatedFormat('d F Y')
        ?? now()->locale('id')->translatedFormat('d F Y');
    $defaultTab = str_contains(strtolower($paymentMethod), 'virtual') || str_contains(strtolower($paymentMethod), 'bca')
        ? 'va'
        : 'qris';
@endphp

<div class="pay-shell">
    <div class="pay-card">
        <header style="text-align: center; padding-bottom: 18px; border-bottom: 1px solid #ebe5de;">
            <span class="order-status-badge {{ $statusClasses[$paymentStatus] ?? 'status-processing' }}">
                {{ $statusLabels[$paymentStatus] ?? ucfirst($paymentStatus) }}
            </span>

            <h1 class="dialog-title" style="margin-top: 12px;">Selesaikan Pembayaran</h1>

            @if($paymentStatus === 'pending')
                <p style="font-size: 12.5px; color: var(--muted); margin-top: 6px;">
                    Batas waktu pembayaran:
                    <strong id="payment-countdown" data-deadline="{{ $deadlineIso }}" style="color: var(--wine); font-variant-numeric: tabular-nums;">24:00:00</strong>
                </p>
            @endif

            <p style="font-size: 12px; color: var(--muted); margin-top: 6px;">
                ID Pesanan: <strong style="color: var(--ink-deep);">{{ $order->kode_pesanan }}</strong>
                &middot;
                Tanggal: <strong style="color: var(--ink-deep);">{{ $orderDate }}</strong>
            </p>
        </header>

        <!-- Total Strip -->
        <div class="summary-strip">
            <div>
                <p style="font-size: 10.5px; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted);">Total Pembayaran</p>
                <strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong>
            </div>
            <button
                type="button"
                id="copy-amount-btn"
                class="copy-link"
                data-amount="{{ (int) $order->total_harga }}"
            >
                <span>Salin Jumlah</span>
            </button>
        </div>

        @if($paymentStatus === 'paid')
            <div class="eure-flash eure-flash--success" style="box-shadow: none; margin-bottom: 20px;">
                <span>Pembayaran sudah diterima. Pesanan Anda sedang diproses.</span>
            </div>
        @else
            <!-- Payment Method Tabs -->
            <div class="pay-tabs" role="tablist" aria-label="Pilih cara pembayaran">
                <button
                    type="button"
                    role="tab"
                    id="tab-qris"
                    aria-selected="{{ $defaultTab === 'qris' ? 'true' : 'false' }}"
                    aria-controls="panel-qris"
                    class="pay-tab {{ $defaultTab === 'qris' ? 'is-active' : '' }}"
                >QRIS Instan</button>
                <button
                    type="button"
                    role="tab"
                    id="tab-va"
                    aria-selected="{{ $defaultTab === 'va' ? 'true' : 'false' }}"
                    aria-controls="panel-va"
                    class="pay-tab {{ $defaultTab === 'va' ? 'is-active' : '' }}"
                >Transfer VA BCA</button>
            </div>

            <!-- Tab 1: QRIS Instan (Preserves Real Existing EURE QRIS Barcode Image) -->
            <div id="panel-qris" role="tabpanel" aria-labelledby="tab-qris" @if($defaultTab !== 'qris') hidden @endif>
                <p class="sr-only">Metode: {{ $paymentMethod }}</p>

                @if($isDemoQris)
                    <div class="pay-qr-frame">
                        <img
                            src="{{ asset(config('qris.image')) }}"
                            alt="QRIS EURE"
                            width="312"
                            height="355"
                            class="pay-qr-img"
                            fetchpriority="high"
                        >
                        <p style="font-size: 11.5px; color: var(--muted); margin-top: 12px;">
                            <strong style="color: var(--wine);">QRIS DEMO</strong> &middot; Nama Rekening: <strong>Eure Official</strong>
                        </p>
                    </div>

                    <div class="pay-guide">
                        <strong style="font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase; color: var(--wine);">Panduan Pembayaran QRIS</strong>
                        <ol>
                            <li><span>1</span><p>Buka aplikasi m-banking atau e-wallet pilihan Anda di ponsel.</p></li>
                            <li><span>2</span><p>Pilih menu <strong>Bayar / QRIS</strong> lalu arahkan kamera ke kode QR di atas.</p></li>
                            <li><span>3</span><p>Periksa detail tagihan (<strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong> ke Eure Official), lalu konfirmasi pembayaran.</p></li>
                        </ol>
                    </div>

                    <form action="/pembayaran/{{ rawurlencode($order->kode_pesanan) }}/konfirmasi-demo" method="POST" style="margin-top: 18px;">
                        @csrf
                        <button type="submit" class="btn-wine">Saya Sudah Membayar (Demo)</button>
                    </form>
                @elseif($canOpenSnap)
                    <div class="pay-qr-frame">
                        <img
                            src="{{ asset(config('qris.image')) }}"
                            alt="QRIS EURE"
                            width="312"
                            height="355"
                            class="pay-qr-img"
                            fetchpriority="high"
                        >
                        <p style="font-size: 11.5px; color: var(--muted); margin-top: 12px;">
                            Nama Rekening: <strong style="color: var(--ink-deep);">Eure Official</strong>
                        </p>
                    </div>

                    <div class="pay-guide">
                        <strong style="font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase; color: var(--wine);">Panduan Pembayaran QRIS</strong>
                        <ol>
                            <li><span>1</span><p>Klik tombol <strong>Bayar dengan Midtrans</strong> untuk membuka pembayaran QRIS resmi.</p></li>
                            <li><span>2</span><p>Pindai kode QR melalui aplikasi m-banking atau e-wallet pilihan Anda.</p></li>
                            <li><span>3</span><p>Periksa detail tagihan (<strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong>) lalu selesaikan pembayaran.</p></li>
                        </ol>
                    </div>

                    <button id="pay-button" type="button" class="btn-wine" style="margin-top: 18px;">Bayar dengan Midtrans</button>
                    <p id="payment-feedback" style="margin-top: 10px; min-height: 20px; text-align: center; font-size: 12.5px; color: var(--wine);" role="status" aria-live="polite"></p>
                @else
                    <div class="auth-notice">
                        @if($paymentStatus === 'pending')
                            @if(!$isPaymentConfigured)
                                Pembayaran online belum dikonfigurasi. Administrator perlu mengisi kunci sandbox Midtrans yang valid. Pesanan Anda tetap tersimpan.
                            @elseif($paymentError)
                                {{ $paymentError }} Pesanan Anda tetap tersimpan.
                            @else
                                Pembayaran online belum tersedia untuk pesanan ini. Silakan hubungi Customer Care untuk bantuan. Pesanan Anda tetap tersimpan.
                            @endif
                        @else
                            Jika Anda memerlukan bantuan terkait pembayaran, silakan hubungi Customer Care.
                        @endif
                    </div>
                @endif
            </div>

            <!-- Tab 2: Transfer Virtual Account BCA -->
            <div id="panel-va" role="tabpanel" aria-labelledby="tab-va" @if($defaultTab !== 'va') hidden @endif>
                @php
                    $isDemoMode = (bool) config('qris.demo');
                    $vaNumberRaw = $isDemoMode ? '80777081234567890' : '';
                    $vaNumberFormatted = $isDemoMode ? '80777 0812 3456 7890' : 'Belum tersedia';
                @endphp

                <div style="background: #faf8f4; border: 1px solid var(--line-strong); border-radius: 5px; padding: 18px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <span style="font-size: 11px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--ink-deep);">Bank Central Asia (BCA)</span>
                        @if($isDemoMode && !$canOpenSnap)
                            <span class="order-status-badge status-processing">DEMO</span>
                        @endif
                    </div>

                    <p style="font-size: 11px; color: var(--muted);">Nomor Virtual Account (BCA / Prima / Bersama)</p>
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-top: 6px;">
                        <code class="va-number">{{ $vaNumberFormatted }}</code>
                        @if($vaNumberRaw !== '')
                            <button type="button" id="copy-va-btn" class="copy-link" data-va="{{ $vaNumberRaw }}">
                                <span>Salin</span>
                            </button>
                        @endif
                    </div>

                    @if($isDemoMode && !$canOpenSnap)
                        <p style="font-size: 11px; color: var(--muted); margin-top: 10px;">Nomor Virtual Account di atas adalah contoh tampilan demo (bukan rekening pembayaran nyata).</p>
                    @endif
                </div>

                <div class="pay-guide">
                    <strong style="font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase; color: var(--wine);">Panduan Pembayaran BCA</strong>
                    <ol>
                        <li><span>1</span><p>Pilih menu <strong>m-Transfer &gt; BCA Virtual Account</strong>.</p></li>
                        <li>
                            <span>2</span>
                            <p>
                                @if($vaNumberRaw !== '')
                                    Masukkan No. Virtual Account <strong>{{ $vaNumberRaw }}</strong> lalu klik <strong>Send</strong>.
                                @else
                                    Klik tombol <strong>Bayar dengan Midtrans</strong> di bawah untuk mendapatkan No. Virtual Account resmi.
                                @endif
                            </p>
                        </li>
                        <li><span>3</span><p>Pastikan nama penerima <strong>EURE</strong> dan nominal sesuai (<strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong>).</p></li>
                    </ol>
                </div>

                @if($canOpenSnap)
                    <button type="button" class="btn-wine js-open-snap" style="margin-top: 18px;">Bayar dengan Midtrans</button>
                @elseif(!$isPaymentConfigured)
                    <div class="auth-notice" style="margin-top: 14px;">
                        Pembayaran online belum dikonfigurasi. Nomor Virtual Account resmi akan muncul setelah kunci Midtrans aktif. Pesanan Anda tetap tersimpan.
                    </div>
                @elseif($paymentError)
                    <div class="auth-notice" style="margin-top: 14px;">
                        {{ $paymentError }} Pesanan Anda tetap tersimpan.
                    </div>
                @endif
            </div>
        @endif

        <!-- Order Summary -->
        <section style="margin-top: 26px; padding-top: 20px; border-top: 1px solid #ebe5de;" aria-labelledby="pay-summary-title">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                <h2 id="pay-summary-title" style="font-size: 11px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--ink-deep);">
                    Ringkasan Pesanan ({{ $totalQty }} Produk)
                </h2>
                <a href="/pesanan-saya/{{ rawurlencode($order->kode_pesanan) }}" class="section-sublink">Lihat Rincian</a>
            </div>

            <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 16px;">
                @foreach($order->detailPesanan as $detail)
                    @php
                        $detailPhoto = ltrim($detail->produk->foto ?? '', '/');
                        if (!$detailPhoto || $detailPhoto === 'images/products/hijab-cokelat.png') {
                            $detailPhoto = 'images/products/eure-brown.jpg';
                        }
                    @endphp
                    <div class="order-item-row">
                        <div class="order-item-thumb" style="width: 50px; height: 60px;">
                            <img
                                src="{{ asset($detailPhoto) }}"
                                alt="{{ $detail->produk?->nama_produk ?? 'Produk' }}"
                                width="50"
                                height="60"
                            >
                        </div>
                        <div class="order-item-info">
                            <div class="order-item-name" style="font-size: 15.5px;">{{ $detail->produk?->nama_produk ?? 'Produk' }}</div>
                            <div class="order-item-meta">{{ $detail->jumlah }} &times; Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</div>
                        </div>
                        <div class="order-item-subtotal" style="font-size: 12.5px;">Rp {{ number_format($detail->harga_satuan * $detail->jumlah, 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>

            <div class="detail-summary-row">
                <span>Subtotal</span>
                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="detail-summary-row">
                <span>Ongkos Kirim</span>
                <span>Rp {{ number_format($order->ongkos_kirim, 0, ',', '.') }}</span>
            </div>
            <div class="detail-summary-row total">
                <span>Total Pembayaran</span>
                <span>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
            </div>
        </section>

        <div style="margin-top: 22px;">
            <a href="/" class="btn-outline-wish">Kembali ke Beranda</a>
        </div>
    </div>
</div>

<script>
    (() => {
        const tabs = Array.from(document.querySelectorAll('.pay-tab'));
        const panels = {
            'tab-qris': document.getElementById('panel-qris'),
            'tab-va': document.getElementById('panel-va'),
        };

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                tabs.forEach((t) => {
                    const active = t === tab;
                    t.classList.toggle('is-active', active);
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                    if (panels[t.id]) panels[t.id].hidden = !active;
                });
            });
        });

        const copyBtn = document.getElementById('copy-amount-btn');
        copyBtn?.addEventListener('click', async () => {
            const amount = copyBtn.dataset.amount || '';
            const label = copyBtn.querySelector('span');
            try {
                await navigator.clipboard.writeText(amount);
                if (label) label.textContent = 'Tersalin!';
                window.setTimeout(() => { if (label) label.textContent = 'Salin Jumlah'; }, 1800);
            } catch (err) {
                if (label) label.textContent = amount;
            }
        });

        const copyVaBtn = document.getElementById('copy-va-btn');
        copyVaBtn?.addEventListener('click', async () => {
            const va = copyVaBtn.dataset.va || '';
            const label = copyVaBtn.querySelector('span');
            try {
                await navigator.clipboard.writeText(va);
                if (label) label.textContent = 'Tersalin!';
                window.setTimeout(() => { if (label) label.textContent = 'Salin'; }, 1800);
            } catch (err) {
                if (label) label.textContent = va;
            }
        });

        const countdownEl = document.getElementById('payment-countdown');
        if (countdownEl?.dataset.deadline) {
            const deadline = new Date(countdownEl.dataset.deadline).getTime();
            const tick = () => {
                const diff = Math.max(0, Math.floor((deadline - Date.now()) / 1000));
                const h = String(Math.floor(diff / 3600)).padStart(2, '0');
                const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
                const s = String(diff % 60).padStart(2, '0');
                countdownEl.textContent = `${h}:${m}:${s}`;
            };
            tick();
            window.setInterval(tick, 1000);
        }
    })();
</script>

@if($canOpenSnap)
    <script src="{{ $snapScriptUrl }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        (() => {
            const payButtons = [document.getElementById('pay-button'), ...document.querySelectorAll('.js-open-snap')].filter(Boolean);
            const paymentFeedback = document.getElementById('payment-feedback');
            const resetButtons = () => {
                payButtons.forEach((btn) => {
                    btn.disabled = false;
                    btn.textContent = 'Bayar dengan Midtrans';
                });
            };

            payButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (!window.snap) {
                        if (paymentFeedback) paymentFeedback.textContent = 'Layanan pembayaran tidak dapat dimuat. Coba lagi beberapa saat.';
                        return;
                    }
                    payButtons.forEach((b) => {
                        b.disabled = true;
                        b.textContent = 'Menghubungkan...';
                    });
                    window.snap.pay(@json($payment->snap_token), {
                        onSuccess: () => {
                            window.location.href = @json(url('/pembayaran/'.rawurlencode($order->kode_pesanan).'/sukses'));
                        },
                        onPending: () => {
                            if (paymentFeedback) paymentFeedback.textContent = 'Pembayaran belum selesai. Anda dapat melanjutkan proses pembayaran.';
                            resetButtons();
                        },
                        onError: () => {
                            if (paymentFeedback) paymentFeedback.textContent = 'Pembayaran gagal diproses. Silakan coba lagi.';
                            resetButtons();
                        },
                        onClose: resetButtons,
                    });
                });
            });
        })();
    </script>
@endif
@endsection

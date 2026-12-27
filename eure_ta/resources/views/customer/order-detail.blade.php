@extends('layouts.customer')

@section('title', 'Detail Pesanan ' . $order->kode_pesanan . ' | EURE')

@section('content')
@php
    $statusLabels = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];
    $statusClasses = [
        'menunggu_pembayaran' => 'status-unpaid',
        'diproses' => 'status-processing',
        'dikirim' => 'status-shipped',
        'selesai' => 'status-completed',
        'dibatalkan' => 'status-cancelled',
    ];
    $status = $order->status_pesanan;
    $statusText = $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status));
    $statusBadgeClass = $statusClasses[$status] ?? 'status-processing';
    $orderQty = $order->detailPesanan->sum('jumlah');
    $orderSubtotal = $order->detailPesanan->sum(fn ($d) => $d->harga_satuan * $d->jumlah);
    $shipping = (int) ($order->ongkos_kirim ?? 0);

    $stepIndex = match ($status) {
        'menunggu_pembayaran' => 0,
        'diproses' => 1,
        'dikirim' => 2,
        'selesai' => 3,
        default => -1,
    };
    $steps = ['Pesanan Dibuat', 'Diproses', 'Dikirim', 'Selesai'];
@endphp

<div class="stack-shell">
    <a href="/pesanan-saya" class="stack-back-link">
        <svg viewBox="0 0 20 20" fill="none" width="15" height="15" aria-hidden="true">
            <path d="M16 10H4m0 0 4-4m-4 4 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>Kembali ke Riwayat Pesanan</span>
    </a>

    <!-- Header & Stepper -->
    <section class="stack-card">
        <div style="display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 20px;">
            <div>
                <p style="font-size: 10.5px; letter-spacing: 0.14em; text-transform: uppercase; color: var(--muted);">Kode Pesanan</p>
                <h1 class="dialog-title" style="margin-top: 2px; margin-bottom: 2px;">{{ $order->kode_pesanan }}</h1>
                <p style="font-size: 12px; color: var(--muted);">
                    {{ $order->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                </p>
            </div>
            <span class="order-status-badge {{ $statusBadgeClass }}">{{ $statusText }}</span>
        </div>

        @if($status === 'dibatalkan')
            <div class="cancel-banner" style="margin-bottom: 0;">
                Pesanan ini telah dibatalkan. Jika Anda memiliki pertanyaan, silakan hubungi EURE Care.
            </div>
        @else
            <div class="order-stepper" style="margin-bottom: 0;" aria-label="Progres pesanan">
                @foreach($steps as $idx => $label)
                    @php
                        $stateClass = $idx < $stepIndex ? 'done' : ($idx === $stepIndex ? 'current' : '');
                    @endphp
                    <div class="step-item {{ $stateClass }}">
                        <span class="step-dot" aria-hidden="true">{{ $idx < $stepIndex ? '✓' : ($idx + 1) }}</span>
                        <span class="step-title">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Shipping Address -->
    <section class="stack-card" aria-labelledby="order-address-title">
        <div class="stack-card-head">
            <h2 id="order-address-title">Alamat Pengiriman</h2>
        </div>
        <p style="font-size: 13.5px; color: var(--ink-deep);">
            <strong>{{ $order->nama_penerima }}</strong>
            @if($order->no_hp_penerima)
                <span style="color: var(--muted);"> &middot; {{ $order->no_hp_penerima }}</span>
            @endif
        </p>
        <p style="font-size: 13px; color: var(--muted); margin-top: 6px; line-height: 1.6;">
            {{ $order->alamat_pengiriman }}
        </p>
        @if($order->no_resi)
            <p style="font-size: 12.5px; color: var(--ink-deep); margin-top: 10px; padding-top: 10px; border-top: 1px solid #f0ebe4;">
                Nomor Resi: <strong style="color: var(--wine);">{{ $order->no_resi }}</strong>
            </p>
        @endif
    </section>

    <!-- Ordered Items -->
    <section class="stack-card" aria-labelledby="order-items-title">
        <div class="stack-card-head">
            <h2 id="order-items-title">Rincian Produk ({{ $orderQty }} Produk)</h2>
        </div>

        <div style="display: flex; flex-direction: column; gap: 14px;">
            @foreach($order->detailPesanan as $detail)
                @php
                    $detailPhoto = ltrim($detail->produk->foto ?? '', '/');
                    if (!$detailPhoto || $detailPhoto === 'images/products/hijab-cokelat.png') {
                        $detailPhoto = 'images/products/eure-brown.jpg';
                    }
                @endphp
                <div class="order-item-row">
                    <div class="order-item-thumb">
                        <img
                            src="{{ asset($detailPhoto) }}"
                            alt="{{ $detail->produk->nama_produk }}"
                            width="68"
                            height="78"
                        >
                    </div>
                    <div class="order-item-info">
                        <div class="order-item-name">{{ $detail->produk->nama_produk }}</div>
                        <div class="order-item-meta">{{ $detail->jumlah }} &times; Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</div>
                    </div>
                    <div class="order-item-subtotal">Rp {{ number_format($detail->harga_satuan * $detail->jumlah, 0, ',', '.') }}</div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Payment Summary -->
    <section class="stack-card" aria-labelledby="order-summary-title">
        <div class="stack-card-head">
            <h2 id="order-summary-title">Ringkasan Pembayaran</h2>
        </div>

        <div class="detail-summary-row">
            <span>Kurir Pengiriman</span>
            <span style="color: var(--ink-deep); font-weight: 500;">{{ $order->kurir ?? 'Belum ditentukan' }}</span>
        </div>
        <div class="detail-summary-row">
            <span>Metode Pembayaran</span>
            <span style="color: var(--ink-deep); font-weight: 500;">{{ $order->pembayaran?->metode_pembayaran ?? 'Belum ditentukan' }}</span>
        </div>
        <div class="detail-summary-row">
            <span>Status Pembayaran</span>
            <span style="color: var(--ink-deep); font-weight: 500;">{{ ucfirst($order->pembayaran?->status_pembayaran ?? 'pending') }}</span>
        </div>
        <div class="detail-summary-row">
            <span>Subtotal Produk</span>
            <span>Rp {{ number_format($orderSubtotal, 0, ',', '.') }}</span>
        </div>
        <div class="detail-summary-row">
            <span>Biaya Pengiriman</span>
            <span>Rp {{ number_format($shipping, 0, ',', '.') }}</span>
        </div>
        <div class="detail-summary-row total">
            <span>Total Tagihan</span>
            <span>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
        </div>

        @if($status === 'menunggu_pembayaran')
            <div style="margin-top: 20px;">
                <a href="/pembayaran/{{ rawurlencode($order->kode_pesanan) }}" class="btn-wine">Selesaikan Pembayaran</a>
            </div>
        @endif

        @if($status === 'dikirim')
            <form action="/pesanan-saya/{{ rawurlencode($order->kode_pesanan) }}/terima" method="POST" style="margin-top: 20px;">
                @csrf
                <button type="submit" class="btn-wine" onclick="return confirm('Pastikan pesanan sudah Anda terima?')">
                    Terima Pesanan
                </button>
            </form>
        @endif
    </section>
</div>
@endsection

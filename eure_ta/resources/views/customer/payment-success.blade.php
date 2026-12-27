@extends('layouts.customer')

@section('title', 'Pembayaran Berhasil | EURE')

@section('content')
<div class="auth-shell">
    <div class="simple-dialog" style="text-align: center;">
        <div style="width: 52px; height: 52px; border-radius: 50%; background: var(--blush); color: var(--wine); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 18px;" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="24" height="24">
                <path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <p style="font-size: 10.5px; letter-spacing: 0.16em; text-transform: uppercase; color: var(--muted);">Pembayaran Terverifikasi</p>
        <h1 class="dialog-title" style="margin-top: 6px;">Pembayaran Berhasil</h1>
        <p class="dialog-sub" style="margin-bottom: 26px;">
            Terima kasih telah berbelanja di EURE. Pesanan Anda dengan kode
            <strong style="color: var(--ink-deep);">{{ $order->kode_pesanan }}</strong>
            sedang kami siapkan untuk pengiriman.
        </p>

        <div style="display: flex; flex-direction: column; gap: 10px;">
            <a href="/pesanan-saya/{{ rawurlencode($order->kode_pesanan) }}" class="btn-wine">Lihat Rincian Pesanan</a>
            <a href="/pesanan-saya" class="btn-outline-wish">Riwayat Pesanan Saya</a>
            <a href="/" class="section-sublink" style="display: inline-block; margin: 10px auto 0;">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection

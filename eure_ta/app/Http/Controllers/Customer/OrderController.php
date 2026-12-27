<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Pesanan::with(['detailPesanan.produk', 'pembayaran'])
            ->where('id_pelanggan', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('customer.orders', compact('orders'));
    }

    public function show($kode)
    {
        $order = Pesanan::with(['detailPesanan.produk', 'pembayaran'])->where('kode_pesanan', $kode)->firstOrFail();

        if ($order->id_pelanggan !== Auth::id()) {
            abort(403);
        }

        return view('customer.order-detail', compact('order'));
    }

    public function receive($kode)
    {
        $order = Pesanan::where('kode_pesanan', $kode)->firstOrFail();

        if ($order->id_pelanggan !== Auth::id()) {
            abort(403);
        }

        if ($order->status_pesanan !== 'dikirim') {
            return back()->with('error', 'Pesanan belum dapat diterima.');
        }

        $order->update(['status_pesanan' => 'selesai']);

        return back()->with('success', 'Pesanan telah diterima dan selesai.');
    }

    public function paymentPage($kode, MidtransService $midtransService)
    {
        $order = Pesanan::with(['detailPesanan.produk', 'pembayaran', 'pelanggan'])
            ->where('kode_pesanan', $kode)
            ->firstOrFail();

        if ($order->id_pelanggan !== Auth::id()) {
            abort(403);
        }

        $payment = $order->pembayaran;
        $isPaymentConfigured = $midtransService->isConfigured();
        $isDemoQris = $payment?->metode_pembayaran === 'QRIS Instant'
            && config('qris.demo');
        $paymentError = null;

        if (
            $isPaymentConfigured
            && $payment?->status_pembayaran === 'pending'
            && (
                blank($payment->snap_token)
                || str_starts_with($payment->snap_token, 'mock-snap-token-')
            )
        ) {
            try {
                $payment->snap_token = $midtransService->createSnapToken(
                    $order,
                    $order->pelanggan,
                    $order->total_harga,
                    $payment->metode_pembayaran
                );
                $payment->save();
            } catch (\Exception $exception) {
                report($exception);
                $paymentError = 'Sesi pembayaran tidak dapat dibuat. Silakan coba lagi beberapa saat.';
            }
        }

        return view('customer.payment-pending', compact('order', 'isPaymentConfigured', 'isDemoQris', 'paymentError'));
    }

    public function confirmDemoQris($kode)
    {
        $order = Pesanan::with('pembayaran')
            ->where('kode_pesanan', $kode)
            ->firstOrFail();

        if ($order->id_pelanggan !== Auth::id()) {
            abort(403);
        }

        if (
            ! config('qris.demo')
            || $order->pembayaran?->metode_pembayaran !== 'QRIS Instant'
            || $order->pembayaran?->status_pembayaran !== 'pending'
        ) {
            abort(404);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($order) {
            $payment = $order->pembayaran()->lockForUpdate()->firstOrFail();
            $payment->update([
                'status_pembayaran' => 'paid',
                'waktu_pembayaran' => now(),
            ]);
            $order->update(['status_pesanan' => 'diproses']);
        });

        return redirect('/pembayaran/'.rawurlencode($order->kode_pesanan))
            ->with('success', 'Pembayaran demo dikonfirmasi. Pesanan masuk ke dashboard admin.');
    }

    public function paymentSuccess($kode, MidtransService $midtransService)
    {
        $order = Pesanan::with(['detailPesanan.produk', 'pembayaran'])->where('kode_pesanan', $kode)->firstOrFail();

        if ($order->id_pelanggan !== Auth::id()) {
            abort(403);
        }

        try {
            if (! $midtransService->syncPaidStatus($order)) {
                return redirect('/pembayaran/'.rawurlencode($order->kode_pesanan))
                    ->with('error', 'Midtrans belum mengonfirmasi pembayaran. Status pesanan masih menunggu.');
            }
        } catch (\Exception $exception) {
            report($exception);

            return redirect('/pembayaran/'.rawurlencode($order->kode_pesanan))
                ->with('error', 'Status pembayaran belum dapat diverifikasi. Silakan coba lagi beberapa saat.');
        }

        return view('customer.payment-success', compact('order'));
    }
}

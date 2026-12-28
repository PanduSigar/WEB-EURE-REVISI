<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Platform;
use App\Models\StokPlatform;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Pesanan::with(['detailPesanan.produk.kategori', 'pembayaran'])
            ->where('id_pelanggan', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('customer.orders', compact('orders'));
    }

    public function show($kode)
    {
        $order = Pesanan::with(['detailPesanan.produk.kategori', 'pembayaran'])->where('kode_pesanan', $kode)->firstOrFail();

        if ($order->id_pelanggan !== Auth::id()) {
            abort(403);
        }

        return view('customer.order-detail', compact('order'));
    }

    public function receive(Request $request, $kode)
    {
        $order = Pesanan::where('kode_pesanan', $kode)->firstOrFail();

        if ($order->id_pelanggan !== Auth::id()) {
            abort(403);
        }

        if ($order->status_pesanan !== 'dikirim') {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Pesanan belum dapat diterima.'], 422);
            }
            return back()->with('error', 'Pesanan belum dapat diterima.');
        }

        $order->update(['status_pesanan' => 'selesai']);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'status' => 'selesai', 'message' => 'Terima kasih! Pesanan '.$order->kode_pesanan.' telah selesai.']);
        }

        return back()->with('success', 'Pesanan telah diterima dan selesai.');
    }

    public function cancel(Request $request, $kode)
    {
        $order = Pesanan::with(['detailPesanan', 'pembayaran'])->where('kode_pesanan', $kode)->firstOrFail();

        if ($order->id_pelanggan !== Auth::id()) {
            abort(403);
        }

        if ($order->status_pesanan !== 'menunggu_pembayaran') {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Hanya pesanan Menunggu Pembayaran yang dapat dibatalkan.'], 422);
            }
            return back()->with('error', 'Hanya pesanan Menunggu Pembayaran yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            $websitePlatform = Platform::where('nama_platform', 'Website')->first();
            if ($websitePlatform) {
                foreach ($order->detailPesanan as $detail) {
                    StokPlatform::where('id_produk', $detail->id_produk)
                        ->where('id_platform', $websitePlatform->id_platform)
                        ->increment('jumlah_stok', (int) $detail->jumlah);
                }
            }
            $order->update(['status_pesanan' => 'dibatalkan']);
            if ($order->pembayaran) {
                $order->pembayaran->update(['status_pembayaran' => 'failed']);
            }
        });

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'status' => 'dibatalkan', 'message' => 'Pesanan '.$order->kode_pesanan.' dibatalkan.']);
        }

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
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

    public function confirmDemoQris(Request $request, $kode)
    {
        $order = Pesanan::with('pembayaran')
            ->where('kode_pesanan', $kode)
            ->firstOrFail();

        if ($order->id_pelanggan !== Auth::id()) {
            abort(403);
        }

        if (
            ! config('qris.demo')
            || $order->pembayaran?->status_pembayaran !== 'pending'
        ) {
            abort(404);
        }

        $selectedMethod = $request->input('metode_pembayaran');
        DB::transaction(function () use ($order, $selectedMethod) {
            $payment = $order->pembayaran()->lockForUpdate()->firstOrFail();
            $update = [
                'status_pembayaran' => 'paid',
                'waktu_pembayaran' => now(),
            ];
            if (in_array($selectedMethod, ['QRIS Instant', 'Transfer Virtual Account BCA'], true)) {
                $update['metode_pembayaran'] = $selectedMethod;
            }
            $payment->update($update);
            $order->update(['status_pesanan' => 'diproses']);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'status' => 'diproses',
                'message' => 'Pembayaran '.$order->kode_pesanan.' diterima. Pesanan sedang diproses.',
            ]);
        }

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

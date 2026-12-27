<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\StokPlatform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $signature = $request->input('signature_key');
        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if ($signature !== $expected) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $pesanan = Pesanan::where('kode_pesanan', $orderId)->first();
        if (! $pesanan) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $status = $request->input('transaction_status');

        DB::transaction(function () use ($pesanan, $status) {
            $payment = $pesanan->pembayaran;
            if (! $payment) {
                $payment = new \App\Models\Pembayaran();
                $payment->id_pesanan = $pesanan->id_pesanan;
            }

            if (in_array($status, ['capture', 'settlement'])) {
                $payment->status_pembayaran = 'paid';
                $pesanan->status_pesanan = 'diproses';
            } elseif ($status === 'expire') {
                $payment->status_pembayaran = 'expired';
                $pesanan->status_pesanan = 'dibatalkan';
                // restore stock on website
                foreach ($pesanan->detailPesanan as $detail) {
                    $stock = StokPlatform::where('id_produk', $detail->id_produk)->where('id_platform', 1)->first();
                    if ($stock) {
                        $stock->increment('jumlah_stok', $detail->jumlah);
                    }
                }
            } elseif (in_array($status, ['cancel', 'deny'])) {
                $payment->status_pembayaran = 'failed';
                $pesanan->status_pesanan = 'dibatalkan';
            }

            $payment->save();
            $pesanan->save();
        });

        return response()->json(['message' => 'Webhook handled']);
    }
}

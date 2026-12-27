<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production', false);
        Config::$isSanitized = config('midtrans.is_sanitized', true);
        Config::$is3ds = config('midtrans.is_3ds', true);
    }

    public function isConfigured(): bool
    {
        $production = (bool) config('midtrans.is_production', false);
        $serverPrefix = $production ? 'Mid-server-' : 'SB-Mid-server-';
        $clientPrefix = $production ? 'Mid-client-' : 'SB-Mid-client-';

        return $this->hasCredential(config('midtrans.server_key'), $serverPrefix)
            && $this->hasCredential(config('midtrans.client_key'), $clientPrefix);
    }

    public function createSnapToken($pesanan, $pelanggan, $totalAmount, string $paymentMethod)
    {
        if (! $this->isConfigured()) {
            throw new \RuntimeException('Midtrans credentials are not configured.');
        }

        $enabledPayments = match ($paymentMethod) {
            'QRIS Instant' => ['qris'],
            'Transfer Virtual Account BCA' => ['bca_va'],
            default => throw new \InvalidArgumentException('Metode pembayaran tidak didukung.'),
        };

        $params = [
            'transaction_details' => [
                'order_id' => $pesanan->kode_pesanan,
                'gross_amount' => (int) round($totalAmount),
            ],
            'enabled_payments' => $enabledPayments,
            'customer_details' => [
                'first_name' => $pelanggan->nama ?? 'Customer',
                'email' => $pelanggan->email ?? 'customer@example.com',
                'phone' => $pelanggan->no_hp ?? '081234567890',
            ],
            'expiry' => [
                'unit' => 'hour',
                'duration' => 24,
            ],
        ];

        return Snap::getSnapToken($params);
    }

    public function syncPaidStatus(Pesanan $pesanan): bool
    {
        if ($pesanan->pembayaran?->status_pembayaran === 'paid') {
            return true;
        }

        if (! $this->isConfigured()) {
            throw new \RuntimeException('Midtrans credentials are not configured.');
        }

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production', false);
        $transaction = Transaction::status($pesanan->kode_pesanan);

        $expectedAmount = number_format((float) $pesanan->total_harga, 2, '.', '');
        $actualAmount = isset($transaction->gross_amount)
            ? number_format((float) $transaction->gross_amount, 2, '.', '')
            : null;

        if (
            ($transaction->order_id ?? null) !== $pesanan->kode_pesanan
            || $actualAmount !== $expectedAmount
        ) {
            throw new \UnexpectedValueException('Midtrans transaction does not match the order.');
        }

        $isPaid = $transaction->transaction_status === 'settlement'
            || (
                $transaction->transaction_status === 'capture'
                && ($transaction->fraud_status ?? null) === 'accept'
            );

        if (! $isPaid) {
            return false;
        }

        DB::transaction(function () use ($pesanan) {
            $payment = Pembayaran::where('id_pesanan', $pesanan->id_pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status_pembayaran === 'paid') {
                return;
            }

            $payment->status_pembayaran = 'paid';
            $payment->waktu_pembayaran = now();
            $payment->save();

            Pesanan::where('id_pesanan', $pesanan->id_pesanan)
                ->where('status_pesanan', 'menunggu_pembayaran')
                ->update(['status_pesanan' => 'diproses']);
        });

        return true;
    }

    private function hasCredential(mixed $credential, string $prefix): bool
    {
        return is_string($credential)
            && str_starts_with($credential, $prefix)
            && strlen($credential) > strlen($prefix)
            && ! str_contains(strtoupper($credential), 'XXXX');
    }
}

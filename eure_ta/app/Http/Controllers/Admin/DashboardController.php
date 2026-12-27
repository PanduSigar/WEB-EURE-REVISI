<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Platform;
use App\Models\StokPlatform;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil tanggal dari parameter query (?tanggal=YYYY-MM-DD), default hari ini
        try {
            $selectedDate = $request->filled('tanggal')
                ? Carbon::parse($request->input('tanggal'))
                : Carbon::today();
        } catch (\Exception $e) {
            $selectedDate = Carbon::today();
        }

        $tanggalValue = $selectedDate->format('Y-m-d');
        $isToday = $selectedDate->isToday();

        // 2. Ambil pesanan sesuai tanggal yang dipilih
        $relations = [];
        $sampleOrder = new Pesanan();
        foreach (['pelanggan', 'user', 'platform', 'detailPesanan.produk', 'pembayaran'] as $rel) {
            $rootRel = explode('.', $rel)[0];
            if (method_exists($sampleOrder, $rootRel)) {
                $relations[] = $rel;
            }
        }

        $orders = Pesanan::with($relations)
            ->whereDate('created_at', $tanggalValue)
            ->latest('created_at')
            ->get();

        // 3. Hitung 4 Ringkasan Status Pesanan pada tanggal terpilih
        $kolomStatus = Schema::hasColumn('pesanan', 'status_pesanan') ? 'status_pesanan' : 'status';

        $orderSummary = [
            'masuk'    => 0,
            'diproses' => 0,
            'dikirim'  => 0,
            'selesai'  => 0,
        ];

        foreach ($orders as $order) {
            $st = strtolower(trim((string) ($order->{$kolomStatus} ?? '')));

            if (in_array($st, ['belum_bayar', 'belum bayar', 'menunggu_pembayaran', 'menunggu pembayaran', 'pending'])) {
                $orderSummary['masuk']++;
            } elseif (in_array($st, ['diproses', 'dikemas', 'sedang dikemas', 'paid', 'dibayar'])) {
                $orderSummary['diproses']++;
            } elseif (in_array($st, ['dikirim', 'dalam pengiriman', 'shipped'])) {
                $orderSummary['dikirim']++;
            } elseif (in_array($st, ['selesai', 'berhasil terkirim', 'delivered', 'completed'])) {
                $orderSummary['selesai']++;
            }
        }

        // 4. Hitung Ringkasan Stok Platform (Web = Biru, Shopee = Oren, WhatsApp = Hijau)
        $platforms = Platform::orderBy('id_platform', 'asc')->get();
        $platformCards = [];

        foreach ($platforms as $platform) {
            $namaLower = strtolower(trim($platform->nama_platform));
            $stokRows = StokPlatform::where('id_platform', $platform->id_platform)->get();

            $totalStok = (int) $stokRows->sum('jumlah_stok');
            $produkKritis = $stokRows->where('jumlah_stok', '<=', 5)->count();

            if (str_contains($namaLower, 'web')) {
                $theme = 'blue';
                $label = 'Web Store';
                $badge = 'WEB';
            } elseif (str_contains($namaLower, 'shopee')) {
                $theme = 'orange';
                $label = 'Shopee';
                $badge = 'SHOPEE';
            } elseif (str_contains($namaLower, 'whatsapp') || str_contains($namaLower, 'wa')) {
                $theme = 'green';
                $label = 'WhatsApp';
                $badge = 'WHATSAPP';
            } else {
                $theme = 'blue';
                $label = $platform->nama_platform;
                $badge = strtoupper($platform->nama_platform);
            }

            $platformCards[] = [
                'id_platform'   => $platform->id_platform,
                'label'         => $label,
                'badge'         => $badge,
                'theme'         => $theme,
                'total_stok'    => $totalStok,
                'produk_kritis' => $produkKritis,
            ];
        }

        // 5. Hitung jumlah transaksi per platform untuk filter tab tabel
        $platformCounts = [
            'all'      => $orders->count(),
            'web'      => 0,
            'shopee'   => 0,
            'whatsapp' => 0,
        ];

        foreach ($orders as $order) {
            $platName = strtolower(trim((string) ($order->platform->nama_platform ?? 'website')));
            if (str_contains($platName, 'shopee')) {
                $platformCounts['shopee']++;
            } elseif (str_contains($platName, 'whatsapp') || str_contains($platName, 'wa')) {
                $platformCounts['whatsapp']++;
            } else {
                $platformCounts['web']++;
            }
        }

        return view('admin.dashboard', compact(
            'orders',
            'orderSummary',
            'platformCards',
            'platformCounts',
            'selectedDate',
            'tanggalValue',
            'isToday',
            'kolomStatus'
        ));
    }
}
<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Platform;
use App\Support\CsvExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        try {
            $selectedDate = $request->filled('tanggal')
                ? Carbon::parse($request->query('tanggal'))->startOfDay()
                : today();
        } catch (\Throwable $e) {
            $selectedDate = today();
        }

        $dateString = $selectedDate->toDateString();
        $ordersOnDate = Pesanan::whereDate('tanggal', $dateString);

        $totalIncomeToday = (clone $ordersOnDate)->sum('total_harga');
        $totalOrdersToday = (clone $ordersOnDate)->count();
        $successfulOrdersToday = (clone $ordersOnDate)->whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])->count();
        $canceledOrdersToday = (clone $ordersOnDate)->where('status_pesanan', 'dibatalkan')->count();
        $pendingOrdersToday = (clone $ordersOnDate)->where('status_pesanan', 'menunggu_pembayaran')->count();

        $totalItemsSoldToday = DB::table('detail_pesanan')
            ->join('pesanan', 'pesanan.id_pesanan', '=', 'detail_pesanan.id_pesanan')
            ->whereDate('pesanan.tanggal', $dateString)
            ->sum('detail_pesanan.jumlah');

        $metrics = [
            'income_today' => $totalIncomeToday,
            'orders_today' => $totalOrdersToday,
            'successful_orders' => $successfulOrdersToday,
            'failed_orders' => $pendingOrdersToday,
            'canceled_orders' => $canceledOrdersToday,
            'items_sold_today' => (int) ($totalItemsSoldToday ?: 0),
        ];

        // Breakdown order per platform pada tanggal terpilih
        $platformOrderCounts = Pesanan::whereDate('tanggal', $dateString)
            ->join('platform', 'platform.id_platform', '=', 'pesanan.id_platform')
            ->select('platform.nama_platform', DB::raw('count(*) as count'))
            ->groupBy('platform.nama_platform')
            ->pluck('count', 'nama_platform')
            ->toArray();

        $platforms = Platform::orderBy('id_platform')->get();

        // Resume pesanan tiap platform (Web, Shopee, WhatsApp)
        $platformStatsRaw = Pesanan::whereDate('tanggal', $dateString)
            ->select(
                'id_platform',
                DB::raw('COUNT(*) as total_pesanan'),
                DB::raw("SUM(CASE WHEN status_pesanan IN ('diproses', 'dikirim', 'selesai') THEN 1 ELSE 0 END) as pesanan_sukses"),
                DB::raw('SUM(total_harga) as total_pemasukan')
            )
            ->groupBy('id_platform')
            ->get()
            ->keyBy('id_platform');

        $platformItemsRaw = DB::table('detail_pesanan')
            ->join('pesanan', 'pesanan.id_pesanan', '=', 'detail_pesanan.id_pesanan')
            ->whereDate('pesanan.tanggal', $dateString)
            ->select('pesanan.id_platform', DB::raw('SUM(detail_pesanan.jumlah) as total_items'))
            ->groupBy('pesanan.id_platform')
            ->pluck('total_items', 'id_platform');

        $platformResumes = $platforms->map(function ($platform) use ($platformStatsRaw, $platformItemsRaw) {
            $stat = $platformStatsRaw->get($platform->id_platform);
            return (object) [
                'id_platform' => $platform->id_platform,
                'nama_platform' => $platform->nama_platform,
                'total_pesanan' => (int) ($stat->total_pesanan ?? 0),
                'pesanan_sukses' => (int) ($stat->pesanan_sukses ?? 0),
                'total_pemasukan' => (float) ($stat->total_pemasukan ?? 0),
                'total_items' => (int) ($platformItemsRaw->get($platform->id_platform) ?? 0),
            ];
        });

        // Kategori terlaris pada tanggal terpilih
        $categorySales = DB::table('detail_pesanan')
            ->join('pesanan', 'pesanan.id_pesanan', '=', 'detail_pesanan.id_pesanan')
            ->join('produk', 'produk.id_produk', '=', 'detail_pesanan.id_produk')
            ->join('kategori', 'kategori.id_kategori', '=', 'produk.id_kategori')
            ->whereDate('pesanan.tanggal', $dateString)
            ->select('kategori.nama_kategori as label', DB::raw('SUM(detail_pesanan.jumlah) as total'))
            ->groupBy('kategori.nama_kategori')
            ->orderByDesc('total')
            ->get();

        $totalCatQty = (int) $categorySales->sum('total');
        $averageOrderValue = $totalOrdersToday > 0 ? round($totalIncomeToday / $totalOrdersToday) : 0;

        $recentOrders = Pesanan::with(['pelanggan', 'platform', 'pembayaran', 'detailPesanan.produk'])
            ->whereDate('tanggal', $dateString)
            ->orderByDesc('created_at')
            ->get();

        $totalTransactions = $recentOrders->count();

        return view('owner.dashboard', compact(
            'selectedDate',
            'metrics',
            'platformOrderCounts',
            'platformResumes',
            'categorySales',
            'totalCatQty',
            'averageOrderValue',
            'platforms',
            'recentOrders',
            'totalTransactions'
        ));
    }

    public function exportDaily(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $date = $validated['tanggal'] ?? today()->toDateString();

        $orders = Pesanan::with(['pelanggan', 'platform', 'pembayaran', 'detailPesanan.produk'])
            ->whereDate('tanggal', $date)
            ->orderBy('created_at')
            ->get();

        $rows = $orders->map(function (Pesanan $order) {
            $products = $order->detailPesanan
                ->map(fn ($detail) => $detail->jumlah . 'x ' . ($detail->produk?->nama_produk ?? 'Produk'))
                ->implode(', ');

            return [
                $order->created_at?->format('H:i') ?? $order->tanggal,
                $order->kode_pesanan,
                $order->platform?->nama_platform ?? '-',
                $order->pelanggan?->nama ?? $order->nama_penerima ?? '-',
                $products,
                $order->pembayaran?->metode_pembayaran ?? '-',
                $order->total_harga,
                $order->status_pesanan,
            ];
        });

        return CsvExporter::download('laporan-harian-' . $date . '.csv', [
            'waktu',
            'kode_pesanan',
            'platform',
            'pelanggan',
            'produk',
            'metode_pembayaran',
            'total_harga',
            'status_pesanan',
        ], $rows);
    }
}

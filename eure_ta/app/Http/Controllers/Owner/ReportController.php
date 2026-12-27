<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Platform;
use App\Support\CsvExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function monthly(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);
        $selectedMonth = $validated['bulan'] ?? today()->format('Y-m');
        $selectedDate = Carbon::createFromFormat('Y-m-d', $selectedMonth . '-01')->locale('id');
        $selectedMonthLabel = $selectedDate->translatedFormat('F Y');
        $isSqlite = DB::connection()->getDriverName() === 'sqlite';

        $reports = DB::table('pesanan')
            ->selectRaw(
                $isSqlite
                    ? "CAST(strftime('%Y', tanggal) AS INTEGER) as tahun, CAST(strftime('%m', tanggal) AS INTEGER) as bulan, SUM(total_harga) as omzet, COUNT(*) as total_transaksi, MAX(created_at) as last_saved_at"
                    : "YEAR(tanggal) as tahun, MONTH(tanggal) as bulan, SUM(total_harga) as omzet, COUNT(*) as total_transaksi, MAX(created_at) as last_saved_at"
            )
            ->groupBy('tahun', 'bulan')
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->get()
            ->map(function ($item) {
                $date = Carbon::createFromDate((int) $item->tahun, (int) $item->bulan, 1)->locale('id');
                $item->nama_bulan = $date->translatedFormat('F');
                $item->periode_label = $date->translatedFormat('F Y');
                $item->periode_key = sprintf('%04d-%02d', $item->tahun, $item->bulan);

                return $item;
            });

        $transactions = Pesanan::with(['pelanggan', 'platform', 'pembayaran', 'detailPesanan.produk'])
            ->whereYear('tanggal', $selectedDate->year)
            ->whereMonth('tanggal', $selectedDate->month)
            ->orderByDesc('created_at')
            ->get();

        $monthlyIncome = (float) $transactions->sum('total_harga');
        $totalTransactions = $transactions->count();
        $successfulOrders = $transactions->whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])->count();
        $pendingOrders = $transactions->where('status_pesanan', 'menunggu_pembayaran')->count();
        $canceledOrders = $transactions->where('status_pesanan', 'dibatalkan')->count();
        $totalItemsSold = (int) $transactions->sum(
            fn (Pesanan $order) => $order->detailPesanan->sum('jumlah')
        );

        $channelRanking = DB::table('pesanan')
            ->join('platform', 'platform.id_platform', '=', 'pesanan.id_platform')
            ->whereYear('pesanan.tanggal', $selectedDate->year)
            ->whereMonth('pesanan.tanggal', $selectedDate->month)
            ->select(
                'platform.id_platform',
                'platform.nama_platform',
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(pesanan.total_harga) as total_omzet')
            )
            ->groupBy('platform.id_platform', 'platform.nama_platform')
            ->orderByDesc('total_orders')
            ->get();

        $topChannelLabel = $channelRanking->first()?->nama_platform ?? 'Belum ada data';
        $averageMonthlyRevenue = (int) round((float) $reports->avg('omzet'));
        $comparisonData = collect(range(11, 0))->map(function (int $monthsBack) use ($selectedDate, $reports) {
            $date = $selectedDate->copy()->subMonths($monthsBack);
            $report = $reports->firstWhere('periode_key', $date->format('Y-m'));

            return (object) [
                'periode_key' => $date->format('Y-m'),
                'label' => $date->translatedFormat('M y'),
                'omzet' => (float) ($report->omzet ?? 0),
            ];
        });
        $maxComparisonRevenue = max(1, (float) $comparisonData->max('omzet'));

        return view('owner.reports.monthly', compact(
            'reports',
            'selectedMonth',
            'selectedDate',
            'selectedMonthLabel',
            'transactions',
            'monthlyIncome',
            'totalTransactions',
            'successfulOrders',
            'pendingOrders',
            'canceledOrders',
            'totalItemsSold',
            'averageMonthlyRevenue',
            'topChannelLabel',
            'channelRanking',
            'comparisonData',
            'maxComparisonRevenue'
        ));
    }

    public function detail($bulan, $tahun)
    {
        $bulan = (int) $bulan;
        $tahun = (int) $tahun;
        $monthDate = Carbon::createFromDate($tahun, $bulan, 1)->locale('id');
        $monthName = $monthDate->translatedFormat('F');

        $rows = Pesanan::with(['pelanggan', 'platform', 'pembayaran', 'detailPesanan.produk'])
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderByDesc('created_at')
            ->get();

        $totalIncome = $rows->sum('total_harga');
        $totalOrders = $rows->count();
        $successfulOrders = $rows->whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])->count();
        $failedOrders = $rows->where('status_pesanan', 'menunggu_pembayaran')->count();
        $canceledOrders = $rows->where('status_pesanan', 'dibatalkan')->count();

        $totalItemsSold = DB::table('detail_pesanan')
            ->join('pesanan', 'pesanan.id_pesanan', '=', 'detail_pesanan.id_pesanan')
            ->whereMonth('pesanan.tanggal', $bulan)
            ->whereYear('pesanan.tanggal', $tahun)
            ->sum('detail_pesanan.jumlah');

        $platforms = Platform::orderBy('id_platform')->get();

        $platformStatsRaw = Pesanan::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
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
            ->whereMonth('pesanan.tanggal', $bulan)
            ->whereYear('pesanan.tanggal', $tahun)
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

        $topPlatform = $platformResumes->sortByDesc('total_pesanan')->first();
        $topChannel = ($topPlatform && $topPlatform->total_pesanan > 0) ? $topPlatform->nama_platform : '—';

        $categorySales = DB::table('detail_pesanan')
            ->join('pesanan', 'pesanan.id_pesanan', '=', 'detail_pesanan.id_pesanan')
            ->join('produk', 'produk.id_produk', '=', 'detail_pesanan.id_produk')
            ->join('kategori', 'kategori.id_kategori', '=', 'produk.id_kategori')
            ->whereMonth('pesanan.tanggal', $bulan)
            ->whereYear('pesanan.tanggal', $tahun)
            ->select('kategori.nama_kategori as label', DB::raw('SUM(detail_pesanan.jumlah) as total'))
            ->groupBy('kategori.nama_kategori')
            ->orderByDesc('total')
            ->get();

        $totalCatQty = (int) $categorySales->sum('total');

        return view('owner.reports.monthly-detail', compact(
            'rows',
            'bulan',
            'tahun',
            'monthName',
            'totalIncome',
            'totalOrders',
            'successfulOrders',
            'failedOrders',
            'canceledOrders',
            'totalItemsSold',
            'topChannel',
            'platformResumes',
            'categorySales',
            'totalCatQty'
        ));
    }

    public function print($bulan, $tahun)
    {
        $rows = DB::table('pesanan')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->get();

        return view('owner.reports.print', compact('rows', 'bulan', 'tahun'));
    }

    public function exportMonthly(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'required_with:tahun', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'required_with:bulan', 'integer', 'between:2000,2100'],
        ]);
        $bulan = $validated['bulan'] ?? null;
        $tahun = $validated['tahun'] ?? null;

        if ($bulan && $tahun) {
            $orders = Pesanan::with(['pelanggan', 'platform', 'pembayaran'])
                ->whereMonth('tanggal', (int) $bulan)
                ->whereYear('tanggal', (int) $tahun)
                ->orderByDesc('created_at')
                ->get();

            $rows = $orders->map(fn (Pesanan $order) => [
                $order->kode_pesanan,
                $order->tanggal,
                $order->platform?->nama_platform ?? '-',
                $order->pelanggan?->nama ?? $order->nama_penerima ?? '-',
                $order->pembayaran?->metode_pembayaran ?? '-',
                $order->total_harga,
                $order->status_pesanan,
            ]);

            return CsvExporter::download("laporan-bulan-{$bulan}-{$tahun}.csv", [
                'kode_pesanan',
                'tanggal',
                'platform',
                'pelanggan',
                'metode_pembayaran',
                'total_harga',
                'status_pesanan',
            ], $rows);
        }

        $isSqlite = DB::connection()->getDriverName() === 'sqlite';
        $reports = DB::table('pesanan')
            ->selectRaw(
                $isSqlite
                    ? "CAST(strftime('%Y', tanggal) AS INTEGER) as tahun, CAST(strftime('%m', tanggal) AS INTEGER) as bulan, SUM(total_harga) as omzet"
                    : "YEAR(tanggal) as tahun, MONTH(tanggal) as bulan, SUM(total_harga) as omzet"
            )
            ->groupBy('tahun', 'bulan')
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->get();

        $rows = $reports->map(fn ($report) => [
            $report->tahun,
            $report->bulan,
            Carbon::createFromDate((int) $report->tahun, (int) $report->bulan, 1)->locale('id')->translatedFormat('F'),
            $report->omzet,
        ]);

        return CsvExporter::download('laporan-bulanan.csv', [
            'tahun',
            'bulan',
            'nama_bulan',
            'omzet',
        ], $rows);
    }
}

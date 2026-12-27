<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Platform;
use App\Models\Produk;
use App\Support\CsvExporter;

class StockMonitorController extends Controller
{
    public function index()
    {
        $platforms = Platform::orderBy('id_platform')->get();

        $products = Produk::with(['kategori', 'stokPlatform.platform'])
            ->orderBy('nama_produk')
            ->get()
            ->map(function ($product) {
                $totalStok = $product->stokPlatform->sum('jumlah_stok');
                $product->total_stok = $totalStok;
                return $product;
            });

        return view('owner.stock-monitor', compact('products', 'platforms'));
    }

    public function export()
    {
        $platforms = Platform::orderBy('id_platform')->get();
        $products = Produk::with(['kategori', 'stokPlatform'])
            ->orderBy('nama_produk')
            ->get();

        $headers = ['id_produk', 'produk', 'kategori', 'harga'];
        foreach ($platforms as $platform) {
            $headers[] = 'stok_' . $platform->nama_platform;
        }
        $headers[] = 'total_stok';
        $headers[] = 'status_stok';

        $rows = $products->map(function (Produk $product) use ($platforms) {
            $stockByPlatform = $platforms->map(fn ($platform) => (int) (
                $product->stokPlatform->firstWhere('id_platform', $platform->id_platform)->jumlah_stok ?? 0
            ));
            $totalStock = (int) $stockByPlatform->sum();
            $status = $totalStock === 0
                ? 'Stok Habis'
                : ($totalStock < 5 ? 'Stok Kritis' : 'Tersedia');

            return array_merge([
                $product->id_produk,
                $product->nama_produk,
                $product->kategori?->nama_kategori ?? 'Umum',
                $product->harga,
            ], $stockByPlatform->all(), [$totalStock, $status]);
        });

        return CsvExporter::download('monitoring-stok.csv', $headers, $rows);
    }
}

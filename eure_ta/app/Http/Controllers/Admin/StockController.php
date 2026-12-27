<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Platform;
use App\Models\Produk;
use App\Models\StokPlatform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class StockController extends Controller
{
    public function index()
    {
        $products = Produk::with(['kategori', 'stokPlatform'])->orderBy('nama_produk', 'asc')->get();
        $platforms = Platform::orderBy('id_platform', 'asc')->get();

        return view('admin.stock', compact('products', 'platforms'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id_produk'   => ['required', 'exists:produk,id_produk'],
            'id_platform' => ['required', 'exists:platform,id_platform'],
            'jumlah_stok' => ['required', 'integer', 'min:0'],
        ]);

        StokPlatform::updateOrCreate(
            [
                'id_produk'   => $validated['id_produk'],
                'id_platform' => $validated['id_platform'],
            ],
            [
                'jumlah_stok' => $validated['jumlah_stok'],
            ]
        );

        // Sinkronkan total stok ke tabel produk jika kolom 'stok' tersedia
        if (Schema::hasColumn('produk', 'stok')) {
            $totalStok = StokPlatform::where('id_produk', $validated['id_produk'])->sum('jumlah_stok');
            Produk::where('id_produk', $validated['id_produk'])->update(['stok' => $totalStok]);
        }

        return back()->with('success', 'Stok produk berhasil diperbarui.');
    }
}

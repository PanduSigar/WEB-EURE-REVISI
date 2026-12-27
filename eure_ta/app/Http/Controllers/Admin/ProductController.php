<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Platform;
use App\Models\Produk;
use App\Models\StokPlatform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Produk::with(['kategori', 'stokPlatform.platform'])
            ->latest('id_produk')
            ->get();
        $categories = Kategori::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        if ($request->filled('harga')) {
            $request->merge([
                'harga' => preg_replace('/\D/', '', $request->harga),
            ]);
        }

        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'nama_produk' => ['required', 'string', 'max:255'],
            'harga'       => ['required', 'numeric', 'min:0'],
            'stok'        => ['nullable', 'integer', 'min:0'],
            'deskripsi'   => ['nullable', 'string'],
            'foto'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $stokAwal = (int) ($validated['stok'] ?? 0);
        unset($validated['stok']);

        if (Schema::hasColumn('produk', 'stok')) {
            $validated['stok'] = $stokAwal;
        }

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $validated['is_active']      = $request->boolean('is_active');
        $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        $validated['is_best_seller'] = $request->boolean('is_best_seller');

        $product = Produk::create($validated);

        foreach (Platform::all() as $platform) {
            $jumlah = strtolower($platform->nama_platform) === 'website' ? $stokAwal : 0;

            StokPlatform::firstOrCreate([
                'id_produk'   => $product->id_produk,
                'id_platform' => $platform->id_platform,
            ], [
                'jumlah_stok' => $jumlah,
            ]);
        }

        return back()->with('success', 'Produk baru berhasil diunggah dan diterbitkan.');
    }

    public function update(Request $request, $id)
    {
        $product = Produk::findOrFail($id);

        if ($request->filled('harga')) {
            $request->merge([
                'harga' => preg_replace('/\D/', '', $request->harga),
            ]);
        }

        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'nama_produk' => ['required', 'string', 'max:255'],
            'harga'       => ['required', 'numeric', 'min:0'],
            'deskripsi'   => ['nullable', 'string'],
            'foto'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($product->foto && Storage::disk('public')->exists($product->foto)) {
                Storage::disk('public')->delete($product->foto);
            }
            $validated['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $validated['is_active']      = $request->boolean('is_active');
        $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        $validated['is_best_seller'] = $request->boolean('is_best_seller');

        $product->update($validated);

        return back()->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Produk::findOrFail($id);

        // Jika produk sudah pernah ada di riwayat pesanan, nonaktifkan agar data transaksi tidak rusak
        if ($product->detailPesanan()->exists()) {
            $product->update(['is_active' => false]);

            return back()->with('success', 'Produk sudah memiliki riwayat pesanan sehingga otomatis dinonaktifkan.');
        }

        DB::transaction(function () use ($product) {
            $product->stokPlatform()->delete();
            $product->keranjang()->delete();
            $product->wishlist()->delete();

            if ($product->foto && Storage::disk('public')->exists($product->foto)) {
                Storage::disk('public')->delete($product->foto);
            }

            $product->delete();
        });

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}

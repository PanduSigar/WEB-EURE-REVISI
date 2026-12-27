<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Platform;
use App\Models\Produk;
use App\Models\StokPlatform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlatformController extends Controller
{
   public function index()
    {
    $platforms = Platform::orderBy('id_platform', 'asc')->get();

    return view('admin.platforms', compact('platforms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_platform' => ['required', 'string', 'max:255', 'unique:platform,nama_platform'],
        ], [
            'nama_platform.unique' => 'Nama platform tersebut sudah terdaftar.',
        ]);

        DB::transaction(function () use ($validated) {
            $platform = Platform::create($validated);

            // Inisialisasi baris stok 0 untuk semua produk yang sudah ada
            foreach (Produk::all() as $produk) {
                StokPlatform::firstOrCreate([
                    'id_produk'   => $produk->id_produk,
                    'id_platform' => $platform->id_platform,
                ], [
                    'jumlah_stok' => 0,
                ]);
            }
        });

        return back()->with('success', 'Platform baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $platform = Platform::findOrFail($id);

        $validated = $request->validate([
            'nama_platform' => [
                'required',
                'string',
                'max:255',
                'unique:platform,nama_platform,' . $platform->id_platform . ',id_platform',
            ],
        ], [
            'nama_platform.unique' => 'Nama platform tersebut sudah digunakan.',
        ]);

        $platform->update($validated);

        return back()->with('success', 'Nama platform berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $platform = Platform::findOrFail($id);

        // Lindungi saluran utama Website agar tidak terhapus tidak sengaja
        if (strtolower(trim($platform->nama_platform)) === 'website') {
            return back()->with('error', 'Platform utama "Website" tidak dapat dihapus.');
        }

        // Cegah penghapusan jika masih ada alokasi stok > 0 pada platform ini
        $masihAdaStok = StokPlatform::where('id_platform', $platform->id_platform)
            ->where('jumlah_stok', '>', 0)
            ->exists();

        if ($masihAdaStok) {
            return back()->with('error', "Platform \"{$platform->nama_platform}\" tidak bisa dihapus karena masih memiliki alokasi stok produk.");
        }

        DB::transaction(function () use ($platform) {
            StokPlatform::where('id_platform', $platform->id_platform)->delete();
            $platform->delete();
        });

        return back()->with('success', 'Platform berhasil dihapus.');
    }
}
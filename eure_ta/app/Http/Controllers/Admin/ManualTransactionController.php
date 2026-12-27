<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Platform;
use App\Models\Produk;
use App\Models\StokPlatform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ManualTransactionController extends Controller
{
    public function index()
    {
        $platforms = Platform::orderBy('id_platform', 'asc')->get();
        $products = Produk::with('stokPlatform')->orderBy('nama_produk', 'asc')->get();

        return view('admin.orders.manual', compact('platforms', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_platform'         => ['required', 'exists:platform,id_platform'],
            'nama_penerima'       => ['required', 'string', 'max:255'],
            'no_hp'               => ['required', 'string', 'max:30'],
            'alamat_pengiriman'   => ['nullable', 'string', 'max:500'],
            'metode_pembayaran'   => ['required', 'string', 'max:100'],
            'items'               => ['required', 'array', 'min:1'],
            'items.*.id_produk'   => ['required', 'exists:produk,id_produk'],
            'items.*.jumlah'      => ['required', 'integer', 'min:1'],
            'items.*.harga'       => ['required', 'numeric', 'min:0'],
        ], [
            'items.required' => 'Tambahkan minimal 1 produk sebelum menyimpan transaksi.',
        ]);

        // Cek kecukupan stok platform sebelum transaksi dijalankan
        $platform = Platform::findOrFail($validated['id_platform']);
        foreach ($validated['items'] as $item) {
            $stokRow = StokPlatform::where('id_produk', $item['id_produk'])
                ->where('id_platform', $platform->id_platform)
                ->first();

            $tersedia = (int) ($stokRow->jumlah_stok ?? 0);
            if ($tersedia < (int) $item['jumlah']) {
                $prd = Produk::find($item['id_produk']);
                $namaPrd = $prd->nama_produk ?? 'Produk';
                return back()->withInput()->with('error', "Stok {$namaPrd} pada saluran {$platform->nama_platform} tidak mencukupi (tersisa {$tersedia} pcs).");
            }
        }

        DB::transaction(function () use ($validated, $platform) {
            $totalBayar = 0;
            foreach ($validated['items'] as $item) {
                $totalBayar += ((float) $item['harga']) * ((int) $item['jumlah']);
            }

            $noHpFormatted = str_starts_with(trim($validated['no_hp']), '+62')
                ? trim($validated['no_hp'])
                : '+62 ' . ltrim(trim($validated['no_hp']), '0');

            // Siapkan data Pesanan sesuai kolom yang tersedia di database
            $orderData = [];
            if (Schema::hasColumn('pesanan', 'kode_pesanan')) {
                $orderData['kode_pesanan'] = 'EUR-' . rand(10000, 99999);
            }
            if (Schema::hasColumn('pesanan', 'id_platform')) {
                $orderData['id_platform'] = $platform->id_platform;
            }
            if (Schema::hasColumn('pesanan', 'tanggal')) {
                $orderData['tanggal'] = now()->toDateString();
            }
            if (Schema::hasColumn('pesanan', 'nama_penerima')) {
                $orderData['nama_penerima'] = $validated['nama_penerima'];
            }
            if (Schema::hasColumn('pesanan', 'no_hp_penerima')) {
                $orderData['no_hp_penerima'] = $noHpFormatted;
            } elseif (Schema::hasColumn('pesanan', 'no_hp')) {
                $orderData['no_hp'] = $noHpFormatted;
            } elseif (Schema::hasColumn('pesanan', 'telepon')) {
                $orderData['telepon'] = $noHpFormatted;
            }
            if (Schema::hasColumn('pesanan', 'alamat_pengiriman')) {
                $orderData['alamat_pengiriman'] = $validated['alamat_pengiriman'] ?: 'Transaksi ' . $platform->nama_platform;
            } elseif (Schema::hasColumn('pesanan', 'alamat')) {
                $orderData['alamat'] = $validated['alamat_pengiriman'] ?: 'Transaksi ' . $platform->nama_platform;
            }
            if (Schema::hasColumn('pesanan', 'total_harga')) {
                $orderData['total_harga'] = $totalBayar;
            } elseif (Schema::hasColumn('pesanan', 'total_bayar')) {
                $orderData['total_bayar'] = $totalBayar;
            }
            if (Schema::hasColumn('pesanan', 'metode_pembayaran')) {
                $orderData['metode_pembayaran'] = $validated['metode_pembayaran'];
            }
            if (Schema::hasColumn('pesanan', 'status_pesanan')) {
                $orderData['status_pesanan'] = 'diproses';
            } elseif (Schema::hasColumn('pesanan', 'status')) {
                $orderData['status'] = 'diproses';
            }

            $pesanan = Pesanan::create($orderData);
            $idPesanan = $pesanan->id_pesanan ?? $pesanan->id;

            // Simpan Detail Pesanan & Potong Stok Platform
            foreach ($validated['items'] as $item) {
                $qty = (int) $item['jumlah'];
                $harga = (float) $item['harga'];
                $subtotal = $qty * $harga;

                $detailData = [
                    'id_pesanan' => $idPesanan,
                    'id_produk'  => $item['id_produk'],
                ];
                if (Schema::hasColumn('detail_pesanan', 'jumlah')) {
                    $detailData['jumlah'] = $qty;
                } elseif (Schema::hasColumn('detail_pesanan', 'qty')) {
                    $detailData['qty'] = $qty;
                }
                if (Schema::hasColumn('detail_pesanan', 'harga_satuan')) {
                    $detailData['harga_satuan'] = $harga;
                } elseif (Schema::hasColumn('detail_pesanan', 'harga')) {
                    $detailData['harga'] = $harga;
                }
                if (Schema::hasColumn('detail_pesanan', 'subtotal')) {
                    $detailData['subtotal'] = $subtotal;
                }

                DetailPesanan::create($detailData);

                // Potong stok pada tabel stok_platform
                $stokPlatform = StokPlatform::where('id_produk', $item['id_produk'])
                    ->where('id_platform', $platform->id_platform)
                    ->first();

                if ($stokPlatform) {
                    $stokPlatform->decrement('jumlah_stok', $qty);
                }

                // Sinkronkan total stok produk jika kolom 'stok' ada
                if (Schema::hasColumn('produk', 'stok')) {
                    $totalStokBaru = StokPlatform::where('id_produk', $item['id_produk'])->sum('jumlah_stok');
                    Produk::where('id_produk', $item['id_produk'])->update(['stok' => $totalStokBaru]);
                }
            }

            // Simpan catatan Pembayaran jika tabel pembayaran tersedia
            if (Schema::hasTable('pembayaran')) {
                $payData = ['id_pesanan' => $idPesanan];
                if (Schema::hasColumn('pembayaran', 'metode_pembayaran')) {
                    $payData['metode_pembayaran'] = $validated['metode_pembayaran'];
                } elseif (Schema::hasColumn('pembayaran', 'metode')) {
                    $payData['metode'] = $validated['metode_pembayaran'];
                }
                if (Schema::hasColumn('pembayaran', 'jumlah_bayar')) {
                    $payData['jumlah_bayar'] = $totalBayar;
                } elseif (Schema::hasColumn('pembayaran', 'total_bayar')) {
                    $payData['total_bayar'] = $totalBayar;
                }
                if (Schema::hasColumn('pembayaran', 'status_pembayaran')) {
                    $payData['status_pembayaran'] = 'paid';
                } elseif (Schema::hasColumn('pembayaran', 'status')) {
                    $payData['status'] = 'lunas';
                }
                Pembayaran::create($payData);
            }
        });

        return back()->with('success', "Transaksi {$platform->nama_platform} berhasil disimpan dan stok telah otomatis dipotong.");
    }
}

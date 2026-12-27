<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Keranjang;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Platform;
use App\Models\StokPlatform;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $items = Keranjang::with('produk')->where('id_pelanggan', Auth::id())->get();
        $subtotal = $items->sum(fn ($item) => $item->produk->harga * $item->quantity);

        return view('customer.checkout', compact('items', 'subtotal'));
    }

    public function process(Request $request, MidtransService $midtransService)
    {
        $request->validate([
            'nama_penerima' => ['required', 'string'],
            'no_hp_penerima' => ['required', 'string'],
            'alamat_pengiriman' => ['required', 'string'],
            'kurir' => ['required', 'in:J&T Express,Kurir Lokal Lombok'],
            'metode_pembayaran' => ['required', 'in:QRIS Instant,Transfer Virtual Account BCA'],
        ]);

        $items = Keranjang::with('produk')->where('id_pelanggan', Auth::id())->get();
        if ($items->isEmpty()) {
            return redirect('/keranjang')->with('error', 'Keranjang masih kosong.');
        }

        $isDemoQris = $request->metode_pembayaran === 'QRIS Instant'
            && config('qris.demo');

        if (! $midtransService->isConfigured() && ! $isDemoQris) {
            return back()->withInput()->withErrors([
                'payment' => 'Pembayaran Midtrans belum dikonfigurasi. Administrator perlu mengisi kunci sandbox yang valid.',
            ]);
        }

        $websitePlatform = Platform::where('nama_platform', 'Website')->first();
        if (! $websitePlatform) {
            return back()->withInput()->withErrors([
                'checkout' => 'Kanal Website belum dikonfigurasi. Silakan hubungi administrator.',
            ]);
        }

        return DB::transaction(function () use ($request, $items, $midtransService, $websitePlatform, $isDemoQris) {
            $stocks = [];
            foreach ($items as $item) {
                $stock = StokPlatform::where('id_produk', $item->id_produk)
                    ->where('id_platform', $websitePlatform->id_platform)
                    ->lockForUpdate()
                    ->first();

                if (! $stock || $stock->jumlah_stok < $item->quantity) {
                    return back()->withInput()->withErrors([
                        'stock' => 'Stok '.$item->produk->nama_produk.' tidak mencukupi. Kurangi jumlah atau hubungi Customer Care.',
                    ]);
                }

                $stocks[$item->id_produk] = $stock;
            }

            $customer = Auth::user();
            $ongkir = $request->kurir === 'J&T Express' ? 35000 : 10000;
            $subtotal = $items->sum(fn ($item) => $item->produk->harga * $item->quantity);
            $total = $subtotal + $ongkir;

            $kode = Pesanan::generateKode();
            $pesanan = Pesanan::create([
                'kode_pesanan' => $kode,
                'id_pelanggan' => $customer->id_pelanggan,
                'nama_penerima' => $request->nama_penerima,
                'no_hp_penerima' => $request->no_hp_penerima,
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'id_platform' => $websitePlatform->id_platform,
                'tanggal' => now()->toDateString(),
                'total_harga' => $total,
                'ongkos_kirim' => $ongkir,
                'kurir' => $request->kurir,
                'status_pesanan' => 'menunggu_pembayaran',
            ]);

            foreach ($items as $item) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_produk' => $item->id_produk,
                    'jumlah' => $item->quantity,
                    'harga_satuan' => $item->produk->harga,
                ]);

                $stocks[$item->id_produk]->decrement('jumlah_stok', $item->quantity);
            }

            $pembayaran = Pembayaran::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pembayaran' => 'pending',
            ]);

            if (! $isDemoQris) {
                $snapToken = $midtransService->createSnapToken(
                    $pesanan,
                    $customer,
                    $total,
                    $request->metode_pembayaran
                );
                $pembayaran->update(['snap_token' => $snapToken]);
            }

            Keranjang::where('id_pelanggan', Auth::id())->delete();

            return redirect('/pembayaran/'.rawurlencode($pesanan->kode_pesanan));
        });
    }
}

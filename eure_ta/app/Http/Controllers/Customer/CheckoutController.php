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
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Keranjang masih kosong.'], 422);
            }
            return redirect('/keranjang')->with('error', 'Keranjang masih kosong.');
        }

        $isDemoPayment = (bool) config('qris.demo');
        $isDemoQris = $request->metode_pembayaran === 'QRIS Instant' && $isDemoPayment;

        if (! $midtransService->isConfigured() && ! $isDemoPayment) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Pembayaran Midtrans belum dikonfigurasi. Administrator perlu mengisi kunci sandbox yang valid.',
                ], 422);
            }
            return back()->withInput()->withErrors([
                'payment' => 'Pembayaran Midtrans belum dikonfigurasi. Administrator perlu mengisi kunci sandbox yang valid.',
            ]);
        }

        $websitePlatform = Platform::where('nama_platform', 'Website')->first();
        if (! $websitePlatform) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Kanal Website belum dikonfigurasi. Silakan hubungi administrator.',
                ], 422);
            }
            return back()->withInput()->withErrors([
                'checkout' => 'Kanal Website belum dikonfigurasi. Silakan hubungi administrator.',
            ]);
        }

        return DB::transaction(function () use ($request, $items, $midtransService, $websitePlatform, $isDemoQris, $isDemoPayment) {
            $stocks = [];
            foreach ($items as $item) {
                $stock = StokPlatform::where('id_produk', $item->id_produk)
                    ->where('id_platform', $websitePlatform->id_platform)
                    ->lockForUpdate()
                    ->first();

                if (! $stock || $stock->jumlah_stok < $item->quantity) {
                    $msg = 'Stok '.$item->produk->nama_produk.' tidak mencukupi. Kurangi jumlah atau hubungi Customer Care.';
                    if ($request->expectsJson()) {
                        return response()->json(['ok' => false, 'message' => $msg], 422);
                    }
                    return back()->withInput()->withErrors(['stock' => $msg]);
                }

                $stocks[$item->id_produk] = $stock;
            }

            $customer = Auth::user();
            $subtotal = $items->sum(fn ($item) => $item->produk->harga * $item->quantity);
            $ongkir = $subtotal >= 300000
                ? 0
                : ($request->kurir === 'J&T Express' ? 35000 : 10000);
            $total = $subtotal + $ongkir;

            // Update customer's default phone/address if empty
            if (empty($customer->no_hp) || empty($customer->alamat)) {
                $customer->no_hp = $customer->no_hp ?: $request->no_hp_penerima;
                $customer->alamat = $customer->alamat ?: $request->alamat_pengiriman;
                $customer->save();
            }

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

            if (! $isDemoQris && $midtransService->isConfigured()) {
                $snapToken = $midtransService->createSnapToken(
                    $pesanan,
                    $customer,
                    $total,
                    $request->metode_pembayaran
                );
                $pembayaran->update(['snap_token' => $snapToken]);
            }

            Keranjang::where('id_pelanggan', Auth::id())->delete();

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'order' => [
                        'kode_pesanan' => $pesanan->kode_pesanan,
                        'nama_penerima' => $pesanan->nama_penerima,
                        'subtotal' => (int) $subtotal,
                        'ongkos_kirim' => (int) $ongkir,
                        'total_harga' => (int) $total,
                        'kurir' => $pesanan->kurir,
                        'metode_pembayaran' => $request->metode_pembayaran,
                        'is_demo' => $isDemoPayment,
                        'qris_image' => asset(config('qris.image')),
                        'payment_url' => url('/pembayaran/'.rawurlencode($pesanan->kode_pesanan)),
                        'orders_url' => url('/pesanan-saya'),
                    ],
                ]);
            }

            return redirect('/pembayaran/'.rawurlencode($pesanan->kode_pesanan));
        });
    }
}

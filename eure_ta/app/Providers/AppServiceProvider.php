<?php

namespace App\Providers;

use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.customer', 'customer.*'], function ($view) {
            static $cachedUserId = false;
            static $cachedIds = [];
            static $cachedCartItems = [];
            static $cachedCartCount = 0;
            static $cachedCustomerJson = null;
            static $cachedSearchCatalog = null;

            $user = Auth::guard('web')->user();
            $userId = $user?->id_pelanggan;

            if ($cachedUserId !== $userId) {
                $cachedUserId = $userId;
                $cachedIds = $userId
                    ? Wishlist::where('id_pelanggan', $userId)->pluck('id_produk')->map(fn ($id) => (int) $id)->all()
                    : [];

                if ($userId) {
                    $cartRows = Keranjang::with('produk.kategori')
                        ->where('id_pelanggan', $userId)
                        ->get()
                        ->filter(fn ($row) => $row->produk !== null);

                    $cachedCartItems = $cartRows->map(function ($row) {
                        $photo = ltrim($row->produk->foto ?? '', '/');
                        if (!$photo || $photo === 'images/products/hijab-cokelat.png') {
                            $photo = 'images/products/eure-brown.jpg';
                        }

                        return [
                            'id_keranjang' => (int) $row->id_keranjang,
                            'id_produk' => (int) $row->produk->id_produk,
                            'name' => $row->produk->nama_produk,
                            'category' => $row->produk->kategori->nama_kategori ?? 'Koleksi',
                            'price' => (int) $row->produk->harga,
                            'qty' => (int) $row->quantity,
                            'image' => asset($photo),
                            'url' => url('/produk/'.$row->produk->id_produk),
                        ];
                    })->values()->all();

                    $cachedCartCount = (int) $cartRows->sum('quantity');
                    $cachedCustomerJson = [
                        'nama' => $user->nama,
                        'email' => $user->email,
                        'no_hp' => $user->no_hp ?? '',
                        'alamat' => $user->alamat ?? '',
                    ];
                } else {
                    $cachedCartItems = [];
                    $cachedCartCount = 0;
                    $cachedCustomerJson = null;
                }
            }

            if ($cachedSearchCatalog === null) {
                try {
                    $cachedSearchCatalog = Produk::with(['kategori', 'stokPlatform'])
                        ->where('is_active', true)
                        ->orderBy('id_produk', 'desc')
                        ->get()
                        ->map(function ($p) {
                            $photo = ltrim($p->foto ?? '', '/');
                            if (!$photo || $photo === 'images/products/hijab-cokelat.png') {
                                $photo = 'images/products/eure-brown.jpg';
                            }
                            $catName = $p->kategori->nama_kategori ?? 'Koleksi';
                            $stock = (int) $p->stokPlatform->sum('jumlah_stok');
                            $spec = $p->deskripsi ?: ($catName.' · All Size');

                            return [
                                'id' => (int) $p->id_produk,
                                'name' => $p->nama_produk,
                                'category' => $catName,
                                'price' => (int) $p->harga,
                                'spec' => $spec,
                                'inStock' => $stock > 0,
                                'stock' => $stock,
                                'image' => asset($photo),
                                'url' => url('/produk/'.$p->id_produk),
                            ];
                        })
                        ->values()
                        ->all();
                } catch (\Throwable $e) {
                    $cachedSearchCatalog = [];
                }
            }

            $view->with([
                'wishlistedProductIds' => $cachedIds,
                'headerWishlistCount' => count($cachedIds),
                'headerCartCount' => $cachedCartCount,
                'headerCartItems' => $cachedCartItems,
                'headerSearchCatalog' => $cachedSearchCatalog,
                'currentCustomerJson' => $cachedCustomerJson,
            ]);
        });
    }
}

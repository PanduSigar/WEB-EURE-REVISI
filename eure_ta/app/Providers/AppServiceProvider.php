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
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.customer', 'customer.*'], function ($view) {
            static $cachedUserId = false;
            static $cachedIds = [];
            static $cachedCartCount = 0;
            static $cachedSearchCatalog = null;

            $userId = Auth::guard('web')->id();
            if ($cachedUserId !== $userId) {
                $cachedUserId = $userId;
                $cachedIds = $userId
                    ? Wishlist::where('id_pelanggan', $userId)->pluck('id_produk')->all()
                    : [];
                $cachedCartCount = $userId
                    ? (int) Keranjang::where('id_pelanggan', $userId)->sum('quantity')
                    : 0;
            }

            if ($cachedSearchCatalog === null) {
                try {
                    $cachedSearchCatalog = Produk::with('kategori')
                        ->where('is_active', true)
                        ->orderBy('id_produk', 'desc')
                        ->get(['id_produk', 'id_kategori', 'nama_produk', 'harga', 'foto'])
                        ->map(function ($p) {
                            $photo = ltrim($p->foto ?? '', '/');
                            if (!$photo || $photo === 'images/products/hijab-cokelat.png') {
                                $photo = 'images/products/eure-brown.jpg';
                            }

                            return [
                                'id' => $p->id_produk,
                                'name' => $p->nama_produk,
                                'category' => $p->kategori->nama_kategori ?? 'Koleksi',
                                'price' => (int) $p->harga,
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
                'headerSearchCatalog' => $cachedSearchCatalog,
            ]);
        });
    }
}

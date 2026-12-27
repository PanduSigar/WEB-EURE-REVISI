<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class HomeController extends Controller
{
    public function index()
    {
        $newArrivals = Produk::with(['kategori', 'stokPlatform'])
            ->where('is_active', true)
            ->where('is_new_arrival', true)
            ->orderBy('id_produk', 'desc')
            ->limit(4)
            ->get();

        $parisProducts = Produk::with(['kategori', 'stokPlatform'])
            ->where('is_active', true)
            ->whereHas('kategori', fn ($q) => $q->where('nama_kategori', 'Hijab Paris'))
            ->orderBy('id_produk', 'desc')
            ->limit(4)
            ->get();

        $viscoseProducts = Produk::with(['kategori', 'stokPlatform'])
            ->where('is_active', true)
            ->whereHas('kategori', fn ($q) => $q->where('nama_kategori', 'Pashmina Viscose'))
            ->orderBy('id_produk', 'desc')
            ->limit(4)
            ->get();

        $allProducts = Produk::with(['kategori', 'stokPlatform'])
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        $bestSellers = Produk::with(['kategori', 'stokPlatform'])
            ->where('is_active', true)
            ->where('is_best_seller', true)
            ->orderBy('id_produk', 'desc')
            ->limit(4)
            ->get();

        return view('customer.home', compact(
            'newArrivals',
            'parisProducts',
            'viscoseProducts',
            'allProducts',
            'bestSellers'
        ));
    }
}

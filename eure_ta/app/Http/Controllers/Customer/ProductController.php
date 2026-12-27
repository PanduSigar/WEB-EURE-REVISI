<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with(['kategori', 'stokPlatform'])->where('is_active', true);
        $categories = Kategori::all();
        $selectedCategory = null;
        $collectionKey = $request->input('koleksi');

        if ($collectionKey === 'new-arrival') {
            $query->where('is_new_arrival', true);
        } elseif ($collectionKey === 'best-seller') {
            $query->where('is_best_seller', true);
        } elseif ($collectionKey === 'all-hijabs') {
            $query->whereHas('kategori', function ($categoryQuery) {
                $categoryQuery->whereNotIn('nama_kategori', ['Accessories', 'Scrunchies']);
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
            $selectedCategory = $categories->firstWhere('id_kategori', $request->kategori);
        }

        if ($request->filled('kategori_nama')) {
            $validated = $request->validate([
                'kategori_nama' => ['string', 'max:100'],
            ]);

            $categoryName = $validated['kategori_nama'];
            if (strcasecmp($categoryName, 'Accessories') === 0) {
                $query->whereHas('kategori', function ($categoryQuery) {
                    $categoryQuery->whereIn('nama_kategori', ['Accessories', 'Scrunchies']);
                });
                $selectedCategory = $categories->firstWhere('nama_kategori', 'Accessories')
                    ?? $categories->firstWhere('nama_kategori', 'Scrunchies');
            } else {
                $query->whereHas('kategori', function ($categoryQuery) use ($categoryName) {
                    $categoryQuery->where('nama_kategori', $categoryName);
                });
                $selectedCategory = $categories->firstWhere('nama_kategori', $categoryName);
            }
        }

        if ($request->filled('q')) {
            $validatedSearch = $request->validate([
                'q' => ['string', 'max:100'],
            ]);
            $searchTerm = trim($validatedSearch['q']);

            if ($searchTerm !== '') {
                $query->where(function ($productQuery) use ($searchTerm) {
                    $productQuery->where('nama_produk', 'like', '%'.$searchTerm.'%')
                        ->orWhere('deskripsi', 'like', '%'.$searchTerm.'%')
                        ->orWhereHas('kategori', function ($categoryQuery) use ($searchTerm) {
                            $categoryQuery->where('nama_kategori', 'like', '%'.$searchTerm.'%');
                        });
                });
            }
        }

        $availability = $request->input('ketersediaan', 'all');
        if ($availability === 'in-stock') {
            $query->whereHas('stokPlatform', function ($stockQuery) {
                $stockQuery->where('jumlah_stok', '>', 0);
            });
        }

        $sort = $request->input('sort', 'terbaru');
        match ($sort) {
            'harga-terendah' => $query->orderBy('harga', 'asc'),
            'harga-tertinggi' => $query->orderBy('harga', 'desc'),
            'nama-az' => $query->orderBy('nama_produk', 'asc'),
            default => $query->orderBy('id_produk', 'desc'),
        };

        $products = $query->get();

        $categoryTitle = match (true) {
            $collectionKey === 'new-arrival' => 'new arrival',
            $collectionKey === 'best-seller' => 'best seller',
            $collectionKey === 'all-hijabs' => 'all hijabs',
            $selectedCategory !== null => strtolower($selectedCategory->nama_kategori),
            $request->filled('q') => 'pencarian: '.trim((string) $request->input('q')),
            $request->filled('kategori') || $request->filled('kategori_nama') => 'kategori tidak ditemukan',
            default => 'all products',
        };

        return view('customer.catalog', compact(
            'products',
            'categoryTitle',
            'categories',
            'selectedCategory',
            'sort',
            'availability',
            'collectionKey'
        ));
    }

    public function show($id)
    {
        $product = Produk::with(['kategori', 'stokPlatform.platform'])->findOrFail($id);
        $recommendations = Produk::with(['kategori', 'stokPlatform'])
            ->where('is_active', true)
            ->where('id_produk', '!=', $product->id_produk)
            ->orderBy('id_produk', 'desc')
            ->limit(4)
            ->get();

        return view('customer.product-detail', compact('product', 'recommendations'));
    }
}

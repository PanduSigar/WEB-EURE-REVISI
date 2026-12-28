<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $items = Wishlist::with(['produk.kategori', 'produk.stokPlatform'])->where('id_pelanggan', Auth::id())->get();

        return view('customer.wishlist', compact('items'));
    }

    public function toggle(Request $request, $id)
    {
        $customerId = Auth::id();
        $wishlist = Wishlist::where('id_pelanggan', $customerId)->where('id_produk', $id)->first();

        if ($wishlist) {
            $wishlist->delete();
            $message = 'Produk dihapus dari wishlist.';

            if ($request->expectsJson()) {
                return response()->json([
                    'wishlisted' => false,
                    'count' => Wishlist::where('id_pelanggan', $customerId)->count(),
                    'message' => $message,
                ]);
            }

            return back()->with('success', $message);
        }

        Wishlist::create([
            'id_pelanggan' => $customerId,
            'id_produk' => $id,
        ]);

        $message = 'Produk ditambahkan ke wishlist.';

        if ($request->expectsJson()) {
            return response()->json([
                'wishlisted' => true,
                'count' => Wishlist::where('id_pelanggan', $customerId)->count(),
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function clear(Request $request)
    {
        Wishlist::where('id_pelanggan', Auth::id())->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'count' => 0,
                'message' => 'Wishlist dikosongkan.',
            ]);
        }

        return back()->with('success', 'Wishlist dikosongkan.');
    }
}

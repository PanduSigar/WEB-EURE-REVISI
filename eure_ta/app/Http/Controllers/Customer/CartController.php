<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $items = Keranjang::with('produk.kategori')->where('id_pelanggan', Auth::id())->get();

        return view('customer.cart', compact('items'));
    }

    public function add(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $quantity = max(1, (int) $request->input('quantity', 1));

        $item = Keranjang::firstOrNew([
            'id_pelanggan' => Auth::id(),
            'id_produk' => $produk->id_produk,
        ]);

        $item->quantity = ($item->exists ? $item->quantity : 0) + $quantity;
        $item->save();

        if ($request->boolean('buy_now')) {
            return redirect('/checkout');
        }

        return redirect('/keranjang')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request)
    {
        foreach ($request->input('items', []) as $id => $quantity) {
            Keranjang::where('id_keranjang', $id)->where('id_pelanggan', Auth::id())->update([
                'quantity' => max(1, (int) $quantity),
            ]);
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove($id)
    {
        Keranjang::where('id_keranjang', $id)->where('id_pelanggan', Auth::id())->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}

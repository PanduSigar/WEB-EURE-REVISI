<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private function serializeCart(): array
    {
        $items = Keranjang::with('produk.kategori')
            ->where('id_pelanggan', Auth::id())
            ->get()
            ->filter(fn ($row) => $row->produk !== null)
            ->map(function ($row) {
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
            })
            ->values();

        return [
            'items' => $items->all(),
            'count' => (int) $items->sum('qty'),
            'subtotal' => (int) $items->sum(fn ($i) => $i['price'] * $i['qty']),
        ];
    }

    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json($this->serializeCart());
        }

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

        if ($request->expectsJson()) {
            return response()->json(array_merge(
                ['ok' => true, 'message' => $produk->nama_produk.' ditambahkan ke keranjang'],
                $this->serializeCart()
            ));
        }

        if ($request->boolean('buy_now')) {
            return redirect('/checkout');
        }

        return redirect('/keranjang')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request)
    {
        foreach ($request->input('items', []) as $id => $quantity) {
            $qty = (int) $quantity;
            if ($qty <= 0) {
                Keranjang::where('id_keranjang', $id)->where('id_pelanggan', Auth::id())->delete();
            } else {
                Keranjang::where('id_keranjang', $id)->where('id_pelanggan', Auth::id())->update([
                    'quantity' => $qty,
                ]);
            }
        }

        if ($request->expectsJson()) {
            return response()->json(array_merge(
                ['ok' => true, 'message' => 'Keranjang diperbarui.'],
                $this->serializeCart()
            ));
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Request $request, $id)
    {
        Keranjang::where('id_keranjang', $id)->where('id_pelanggan', Auth::id())->delete();

        if ($request->expectsJson()) {
            return response()->json(array_merge(
                ['ok' => true, 'message' => 'Produk dihapus dari keranjang.'],
                $this->serializeCart()
            ));
        }

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Kategori::orderBy('id_kategori', 'asc')->get();

        return view('admin.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255', 'unique:kategori,nama_kategori'],
        ], [
            'nama_kategori.unique' => 'Nama kategori tersebut sudah ada.',
        ]);

        Kategori::create($validated);

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $category = Kategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:255',
                'unique:kategori,nama_kategori,' . $category->id_kategori . ',id_kategori',
            ],
        ], [
            'nama_kategori.unique' => 'Nama kategori tersebut sudah digunakan.',
        ]);

        $category->update($validated);

        return back()->with('success', 'Nama kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $category = Kategori::findOrFail($id);

        // Cegah penghapusan jika masih ada produk yang memakai kategori ini
        if (Produk::where('id_kategori', $category->id_kategori)->exists()) {
            return back()->with('error', "Kategori \"{$category->nama_kategori}\" tidak bisa dihapus karena masih memiliki produk.");
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}

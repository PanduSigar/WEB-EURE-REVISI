<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Pelanggan::all();

        return view('admin.customers', compact('customers'));
    }

    public function toggle($id)
    {
    $pelanggan = \App\Models\Pelanggan::findOrFail($id);
    $pelanggan->status = strtolower($pelanggan->status) === 'aktif' ? 'nonaktif' : 'aktif';
    $pelanggan->save();

    return back()->with('success', "Status pelanggan {$pelanggan->nama} berhasil diperbarui menjadi {$pelanggan->status}.");
}
}

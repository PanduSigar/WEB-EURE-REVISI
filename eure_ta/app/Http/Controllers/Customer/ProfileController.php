<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $customer = Auth::user();
        $orderCount = $customer->pesanan()->count();

        return view('customer.profile.index', compact('customer', 'orderCount'));
    }

    public function update(Request $request)
    {
        $customer = Auth::user();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:pelanggan,email,'.$customer->id_pelanggan.',id_pelanggan'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $customer->nama = $data['nama'];
        $customer->email = $data['email'];
        $customer->no_hp = $data['no_hp'] ?? $customer->no_hp;
        $customer->alamat = $data['alamat'] ?? $customer->alamat;

        if (! empty($data['password'])) {
            $customer->password = Hash::make($data['password']);
        }

        $customer->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function security()
    {
        $customer = Auth::user();
        $orderCount = $customer->pesanan()->count();

        return view('customer.profile.security', compact('customer', 'orderCount'));
    }

    public function updatePassword(Request $request)
    {
        $customer = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'different:current_password'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
            'new_password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ]);

        if (!Hash::check($validated['current_password'], $customer->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi saat ini tidak sesuai.',
            ]);
        }

        $customer->password = Hash::make($validated['new_password']);
        $customer->save();

        return back()->with('success', 'Kata sandi akun berhasil diperbarui.');
    }
}

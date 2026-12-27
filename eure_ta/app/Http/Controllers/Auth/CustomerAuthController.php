<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    public function index()
    {
        return view('customer.register');
    }

    public function register()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->intended('/');
        }

        return view('customer.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:pelanggan,email'],
            'password' => ['required', 'min:8', 'confirmed'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^\+62\d{8,15}$/'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ]);

        $pelanggan = Pelanggan::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'] ?? null,
            'status' => 'aktif',
        ]);

        Auth::guard('web')->login($pelanggan);

        return redirect()->intended('/')->with('success', 'Akun berhasil dibuat.');
    }

    public function login(Request $request)
    {
        if (Auth::guard('web')->check()) {
            return redirect()->intended('/');
        }

        if ($request->isMethod('post')) {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required', 'min:8'],
            ]);

            if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();

                return redirect()->intended('/');
            }

            return back()->withErrors(['email' => 'Kredensial tidak valid.'])->onlyInput('email');
        }

        return view('customer.login');
    }

    public function forgotPassword()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->intended('/');
        }

        return view('customer.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^\+62\d{8,15}$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $pelanggan = Pelanggan::where('email', $validated['email'])
            ->where('no_hp', $validated['no_hp'])
            ->first();

        if (! $pelanggan) {
            return back()
                ->withErrors(['email' => 'Data email dan nomor WhatsApp tidak cocok dengan akun yang terdaftar.'])
                ->onlyInput('email', 'no_hp');
        }

        $pelanggan->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('customer.login')
            ->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru.');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

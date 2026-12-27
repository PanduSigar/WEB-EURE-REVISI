<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function login(Request $request)
    {
        $isOwner = $request->is('pemilik/*');
        $role = $isOwner ? 'pemilik' : 'admin';
        $dashboard = $isOwner ? '/pemilik/dashboard' : '/admin/dashboard';
        $loginView = $isOwner ? 'owner.login' : 'admin.login';
        $guard = Auth::guard('admin');

        if ($guard->check() && $guard->user()->role === $role) {
            return redirect()->intended($dashboard);
        }

        if ($request->isMethod('post')) {
            $identifier = trim((string) $request->input('email'));

            $request->validate([
                'email' => ['required', 'max:255'],
                'password' => ['required', 'min:8'],
            ]);

            $credentials = [
                'password' => $request->input('password'),
                'role' => $role,
            ];

            if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
                $credentials['email'] = $identifier;
            } else {
                $credentials['username'] = $identifier;
            }

            if ($guard->attempt($credentials)) {
                $request->session()->regenerate();

                return redirect()->intended($dashboard);
            }

            return back()->withErrors([
                'email' => 'Kredensial '.($isOwner ? 'pemilik' : 'admin').' tidak valid.',
            ])->onlyInput('email');
        }

        return view($loginView);
    }

    public function logout(Request $request)
    {
        $user = Auth::guard('admin')->user();

        Auth::guard('admin')->logout();
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect(
            $user && $user->role === 'pemilik'
                ? '/pemilik/masuk'
                : '/admin/masuk'
        );
    }
}

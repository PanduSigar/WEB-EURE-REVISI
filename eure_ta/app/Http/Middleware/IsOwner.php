<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsOwner
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth('admin')->check() || auth('admin')->user()->role !== 'pemilik') {
            return redirect()->route('owner.login')->withErrors([
                'email' => 'Silakan masuk menggunakan akun pemilik.',
            ]);
        }

        return $next($request);
    }
}

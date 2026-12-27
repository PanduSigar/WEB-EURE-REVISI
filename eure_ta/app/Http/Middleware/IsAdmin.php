<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth('admin')->check() || auth('admin')->user()->role !== 'admin') {
            return redirect()->route('admin.login')->withErrors([
                'email' => 'Silakan masuk menggunakan akun admin.',
            ]);
        }

        return $next($request);
    }
}

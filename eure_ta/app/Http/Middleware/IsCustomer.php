<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsCustomer
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth('web')->check()) {
            return redirect('/masuk')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        return $next($request);
    }
}

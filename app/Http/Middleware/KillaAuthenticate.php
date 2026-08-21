<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KillaAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        // Cukup pakai auth Laravel bawaan, tidak perlu hit API
        if (!Auth::check()) {
            return redirect('/login');
        }

        return $next($request);
    }
}

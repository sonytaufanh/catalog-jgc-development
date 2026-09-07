<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DetectInstance
{
    public function handle(Request $request, Closure $next)
    {
        $port = $request->getPort();
        $instance = ($port == 8001) ? 'full' : 'catalog';
        config(['app.instance' => $instance]);
        config(['session.cookie' => $instance === 'catalog'
            ? 'catalog_jgc_public'
            : 'catalog_jgc_session']);

        if ($instance === 'catalog') {
            $path = $request->path();
            $blocked = ['login', 'login-action', 'home', 'logout', 'change-password'];
            $isBlocked = in_array($path, $blocked)
                || str_starts_with($path, 'admin')
                || str_starts_with($path, 'sales/detail');

            if ($isBlocked && !$request->wantsJson()) {
                return redirect('/');
            }
        }

        return $next($request);
    }
}

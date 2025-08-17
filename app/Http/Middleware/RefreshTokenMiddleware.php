<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RefreshTokenMiddleware
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {    
            // Refresh token jika user aktif
            Auth::refresh();
        }

        return $next($request);
    }
}


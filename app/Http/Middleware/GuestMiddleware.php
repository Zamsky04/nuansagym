<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class GuestMiddleware
{
    /**
     * Jika sudah login, jangan boleh akses halaman guest (mis. /login)
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Arahkan ke dashboard utama
            return redirect()->route('dashboard.index');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSeller
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if (! $request->user()->isPenjual()) {
            abort(403, 'Akses Ditolak: Halaman ini hanya diperuntukkan bagi Penjual UMKM.');
        }

        return $next($request);
    }
}

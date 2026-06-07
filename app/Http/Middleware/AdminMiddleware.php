<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek: apakah sudah login DAN berstatus admin?
        if (!auth()->check() || !auth()->user()->is_admin) {
            // Jika bukan admin, redirect ke homepage dengan pesan error
            abort(403, 'Akses ditolak. Hanya admin yang diizinkan masuk ke area ini.');
        }

        return $next($request);
    }
}
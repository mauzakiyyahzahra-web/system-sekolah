<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AksesGuru
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->role !== 'guru') {
            abort(403, 'Akses dibatasi. Halaman ini hanya untuk Guru.');
        }

        abort_unless($request->user()->is_active, 403, 'Akun guru sedang dinonaktifkan.');

        return $next($request);
    }
}

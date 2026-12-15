<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Panel admin hanya untuk pengguna dengan is_admin = true.
 * Pengguna biasa yang sudah login menerima 403.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->is_admin && $request->user()?->is_active, 403, 'Anda tidak memiliki akses ke panel admin.');

        return $next($request);
    }
}

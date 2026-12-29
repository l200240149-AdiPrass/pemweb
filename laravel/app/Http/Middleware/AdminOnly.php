<?php

/**
 * Middleware pembatas akses. Hanya pengguna yang sudah login dan memiliki is_admin bernilai true yang boleh melanjutkan.
 */


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->is_admin, 403);
        return $next($request);
    }
}

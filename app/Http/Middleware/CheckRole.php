<?php

namespace App\\Http\\Middleware;

use Closure;
use Illuminate\\Http\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class CheckRole
{
    /**
     * Restrict access to users with one of the supplied role names.
     *
     * @param  array<int, string>  $roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        abort_unless($user && $user->is_active, 403);
        abort_unless(
            in_array(strtolower((string) $user->role?->nama_role), array_map('strtolower', $roles), true),
            403,
            'Akses ditolak. Role Anda tidak memiliki izin.'
        );

        return $next($request);
    }
}

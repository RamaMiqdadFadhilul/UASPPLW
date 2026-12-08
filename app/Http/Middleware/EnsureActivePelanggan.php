<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActivePelanggan
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        abort_unless(
            $user && $user->is_active,
            403
        );

        $roleName = Role::whereKey($user->role_id)
            ->value('nama_role');

        abort_unless(
            strtolower((string) $roleName) === 'pelanggan',
            403
        );

        return $next($request);
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        abort_unless($request->user()?->role->value === $role, 403);

        // Akun siswa wajib terhubung dengan data siswa.
        abort_if($role === 'siswa' && ! $request->user()->siswa, 403);

        return $next($request);
    }
}

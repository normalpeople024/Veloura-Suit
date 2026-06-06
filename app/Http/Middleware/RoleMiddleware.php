<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Cek akun aktif
        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Akun Anda telah dinonaktifkan. Hubungi Owner.');
        }

        // Owner selalu bisa akses semua route
        if ($user->isOwner()) {
            return $next($request);
        }

        // Cek role
        if (!in_array($user->role, $roles)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Cek branch — admin & cs harus punya branch
        if (!$user->isOwner() && !$user->branch_id) {
            abort(403, 'Akun Anda belum terdaftar di cabang manapun. Hubungi Owner.');
        }

        return $next($request);
    }
}
<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {
        $user = $request->user();

        // Pastikan pengguna sudah login dan aktif
        if (!$user || !$user->is_active) {
            auth()->logout();

            return redirect()->route('login')
                ->with('error', 'Akun Anda tidak aktif atau sesi telah berakhir.');
        }

        // Periksa hak akses berdasarkan role
        if (!in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}

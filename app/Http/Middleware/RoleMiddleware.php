<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role)
    {
        if ($role === 'admin' && Auth::guard('admin')->check()) {
            return $next($request);
        }

        if ($role === 'pelanggan' && Auth::guard('pelanggan')->check()) {
            return $next($request);
        }

        // Jika admin salah login → arahkan ke admin login
        if ($role === 'admin') {
            return redirect()->route('admin.login');
        }

        // Jika pelanggan salah login → ke pelanggan login
        return redirect()->route('pelanggan.login');
    }
}

<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // Jika akses route admin, arahkan ke login admin
        if ($request->is('admin/*')) {
            return route('admin.login');
        }

        // Default → login pelanggan
        return route('pelanggan.login');
    }
}

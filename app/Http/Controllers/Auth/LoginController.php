<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login tunggal
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * SMART LOGIN
     * Admin & Pelanggan login dari 1 form
     */
    public function smartLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 1. Coba login sebagai ADMIN
        if (Auth::guard('admin')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            return redirect()->route('admin.dashboard');
        }

        // 2. Coba login sebagai PELANGGAN
        if (Auth::guard('pelanggan')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            return redirect()->route('pelanggan.dashboard');
        }

        // 3. Kalau dua-duanya gagal
        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ]);
    }

    /**
     * LOGOUT untuk kedua guard
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        Auth::guard('pelanggan')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

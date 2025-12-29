<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Tampilkan form registrasi pelanggan
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi pelanggan
     */
    public function register(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_telp'        => 'required|string|max:20',
            'email'          => 'required|email|unique:pelanggan,email',
            'password'       => 'required|min:6|confirmed',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_telp'        => $request->no_telp,
            'email'          => $request->email,
            'alamat'         => '',
            'password'       => Hash::make($request->password),
            'total_poin'     => 0,
        ]);

        return redirect()->route('login')
            ->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PelangganProfileController extends Controller
{
    /** Tampilkan profil pelanggan */
    public function show()
    {
        $user = Auth::guard('pelanggan')->user();
        return view('pelanggan.profil.show', compact('user'));
    }

    /** Edit profil pelanggan */
    public function edit()
    {
        $user = Auth::guard('pelanggan')->user();
        return view('pelanggan.profil.edit', compact('user'));
    }

    /** Update profil pelanggan */
    public function update(Request $request)
    {
        $user = Auth::guard('pelanggan')->user();

        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'email'          => 'required|email',
            'no_telp'        => 'required|string|max:20',
            'alamat'         => 'nullable|string',
        ]);

        $user->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'email'          => $request->email,
            'no_telp'        => $request->no_telp,
            'alamat'         => $request->alamat,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    /** Halaman ubah password */
    public function editPassword()
    {
        return view('pelanggan.profil.password');
    }

    /** Update password */
    public function updatePassword(Request $request)
    {
        $user = Auth::guard('pelanggan')->user();

        $request->validate([
            'password_lama'       => 'required',
            'password_baru'       => 'required|min:6',
            'password_konfirmasi' => 'required|same:password_baru',
        ]);

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Password lama salah.');
        }

        $user->update([
            'password' => Hash::make($request->password_baru)
        ]);

        return back()->with('success', 'Password berhasil diperbarui!');
    }
}

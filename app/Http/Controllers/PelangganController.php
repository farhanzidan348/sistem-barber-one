<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PelangganController extends Controller
{
    /**
     * Tampilkan daftar pelanggan
     */
    public function index()
    {
        $pelanggan = Pelanggan::orderBy('id_pelanggan', 'desc')->get();
        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    /**
     * Form tambah pelanggan
     */
    public function create()
    {
        return view('admin.pelanggan.create');
    }

    /**
     * Simpan pelanggan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'email'          => 'nullable|email',
            'no_telp'        => 'required|string|max:15',
            'alamat'         => 'nullable|string',
            'password'       => 'required|string|min:6',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'email'          => $request->email,
            'no_telp'        => $request->no_telp,
            'alamat'         => $request->alamat,
            'password'       => Hash::make($request->password),
        ]);

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    /**
     * Form edit pelanggan
     */
    public function edit(Pelanggan $pelanggan)
    {
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update pelanggan
     */
    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'email'          => 'nullable|email',
            'no_telp'        => 'required|string|max:15',
            'alamat'         => 'nullable|string',
            'password'       => 'nullable|string|min:6',
        ]);

        $data = [
            'nama_pelanggan' => $request->nama_pelanggan,
            'email'          => $request->email,
            'no_telp'        => $request->no_telp,
            'alamat'         => $request->alamat,
        ];

        // kalau password diisi → update
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $pelanggan->update($data);

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil diperbarui!');
    }

    /**
     * Hapus pelanggan
     */
    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus!');
    }
}

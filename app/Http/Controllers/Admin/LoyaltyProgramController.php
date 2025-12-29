<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyProgram;
use Illuminate\Http\Request;

class LoyaltyProgramController extends Controller
{
    public function index()
    {
        $programs = LoyaltyProgram::orderBy('id_program', 'desc')->get();
        return view('admin.loyalty.index', compact('programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_program' => 'required|string|max:100',
            'syarat_poin' => 'required|integer|min:1',
            'reward' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);
        LoyaltyProgram::create($request->all());
        return redirect()->back()->with('success', 'Program loyalitas berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $program = LoyaltyProgram::findOrFail($id);
        $request->validate([
            'nama_program' => 'required|string|max:100',
            'syarat_poin' => 'required|integer|min:1',
            'reward' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);
        $program->update($request->all());
        return redirect()->back()->with('success', 'Program loyalitas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $program = LoyaltyProgram::findOrFail($id);
        $program->delete();
        return redirect()->back()->with('success', 'Program loyalitas berhasil dihapus.');
    }
}

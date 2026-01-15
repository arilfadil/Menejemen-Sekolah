<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggaran;

class PelanggaranController extends Controller
{
    /**
     * Tampilkan data pelanggaran
     */
    public function index()
    {
        $pelanggaran = Pelanggaran::latest()->get();
        return view('admin.pelanggaran.index', compact('pelanggaran'));
    }

    /**
     * Form tambah pelanggaran
     */
    public function create()
    {
        return view('admin.pelanggaran.create');
    }

    /**
     * Simpan data pelanggaran
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggaran' => 'required|string|max:255',
            'poin'             => 'required|integer'
        ]);

        Pelanggaran::create([
            'nama_pelanggaran' => $request->nama_pelanggaran,
            'poin'             => $request->poin,
        ]);

        return redirect()->route('pelanggaran.index')
            ->with('success', 'Pelanggaran berhasil ditambahkan');
    }

    /**
     * Form edit pelanggaran
     */
    public function edit(Pelanggaran $pelanggaran)
    {
        return view('admin.pelanggaran.edit', compact('pelanggaran'));
    }

    /**
     * Update data pelanggaran
     */
    public function update(Request $request, Pelanggaran $pelanggaran)
    {
        $request->validate([
            'nama_pelanggaran' => 'required|string|max:255',
            'poin'             => 'required|integer'
        ]);

        $pelanggaran->update([
            'nama_pelanggaran' => $request->nama_pelanggaran,
            'poin'             => $request->poin,
        ]);

        return redirect()->route('pelanggaran.index')
            ->with('success', 'Pelanggaran berhasil diperbarui');
    }

    /**
     * Hapus data pelanggaran
     */
    public function destroy(Pelanggaran $pelanggaran)
    {
        $pelanggaran->delete();

        return redirect()->route('pelanggaran.index')
            ->with('success', 'Pelanggaran berhasil dihapus');
    }
}

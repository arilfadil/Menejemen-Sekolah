<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    public function index()
    {
        $prestasi = Prestasi::latest()->get();
        return view('admin.prestasi.index', compact('prestasi'));
    }

    // =========================
    // FORM TAMBAH
    // =========================
    public function create()
    {
        return view('admin.prestasi.create');
    }

    // =========================
    // PROSES SIMPAN (TAMBAH)
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'nama_prestasi' => 'required|string|max:255',
            'poin'          => 'required|integer'
        ]);

        Prestasi::create([
            'nama_prestasi' => $request->nama_prestasi,
            'poin'          => $request->poin,
        ]);

        return redirect()->route('prestasi.index')
            ->with('success', 'Prestasi berhasil ditambahkan');
    }

    public function edit(Prestasi $prestasi)
    {
        return view('admin.prestasi.edit', compact('prestasi'));
    }

    public function update(Request $request, Prestasi $prestasi)
    {
        $request->validate([
            'nama_prestasi' => 'required|string|max:255',
            'poin'          => 'required|integer'
        ]);

        $prestasi->update($request->all());

        return redirect()->route('prestasi.index')
            ->with('success', 'Prestasi berhasil diperbarui');
    }

    public function destroy(Prestasi $prestasi)
    {
        $prestasi->delete();
        return back()->with('success', 'Prestasi berhasil dihapus');
    }
}

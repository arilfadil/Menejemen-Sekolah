<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    /**
     * Tampilkan daftar mata pelajaran
     */
    public function index()
    {
        $mapel = MataPelajaran::with('kelas')
            ->orderBy('nama_mapel')
            ->get();

        return view('admin.mapel.index', compact('mapel'));
    }

    /**
     * Form tambah mata pelajaran
     */
    public function create()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('admin.mapel.create', compact('kelas'));
    }

    /**
     * Simpan data mata pelajaran
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|string|max:20|unique:mata_pelajaran,kode_mapel',
            'nama_mapel' => 'required|string|max:100',
            'kelas_id'   => 'required|exists:kelas,id',
            'keterangan' => 'nullable|string',
        ]);

        MataPelajaran::create([
            'kode_mapel' => $request->kode_mapel,
            'nama_mapel' => $request->nama_mapel,
            'kelas_id'   => $request->kelas_id,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('mapel.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan');
    }

    /**
     * Form edit mata pelajaran
     */
    public function edit(MataPelajaran $mapel)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('admin.mapel.edit', compact('mapel', 'kelas'));
    }

    /**
     * Update data mata pelajaran
     */
    public function update(Request $request, MataPelajaran $mapel)
    {
        $request->validate([
            'kode_mapel' => 'required|string|max:20|unique:mata_pelajaran,kode_mapel,' . $mapel->id,
            'nama_mapel' => 'required|string|max:100',
            'kelas_id'   => 'required|exists:kelas,id',
            'keterangan' => 'nullable|string',
        ]);

        $mapel->update([
            'kode_mapel' => $request->kode_mapel,
            'nama_mapel' => $request->nama_mapel,
            'kelas_id'   => $request->kelas_id,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('mapel.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui');
    }

    /**
     * Hapus mata pelajaran
     */
    public function destroy(MataPelajaran $mapel)
    {
        $mapel->delete();

        return redirect()
            ->route('mapel.index')
            ->with('success', 'Mata pelajaran berhasil dihapus');
    }
}

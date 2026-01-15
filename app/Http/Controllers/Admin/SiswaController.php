<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('kelas')->latest()->get();
        return view('admin.siswa.index', compact('siswa'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('admin.siswa.create', compact('kelas'));
    }

    public function store(Request $request)
{
    $request->validate([
        'nis'           => 'required|unique:siswa,nis',
        'nama'          => 'required',
        'jenis_kelamin' => 'required|in:L,P',
        'kelas_id'      => 'required|exists:kelas,id',
        'alamat'        => 'nullable',
        'status'        => 'required'
    ]);

    Siswa::create([
        'nis'           => $request->nis,
        'nama'          => $request->nama,
        'jenis_kelamin' => $request->jenis_kelamin,
        'kelas_id'      => $request->kelas_id,
        'alamat'        => $request->alamat,
        'status'        => $request->status,
    ]);

    return redirect()
        ->route('siswa.index')
        ->with('success', 'Siswa berhasil ditambahkan');
}


    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::all();
        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nis' => 'required|unique:siswa,nis,' . $siswa->id,
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'kelas_id' => 'required',
            'foto' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('siswa', 'public');
        }

        $siswa->update($data);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diupdate');
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }

        $siswa->delete();

        return back()->with('success', 'Data siswa berhasil dihapus');
    }
}

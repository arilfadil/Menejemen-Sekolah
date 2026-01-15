<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKelas;
use App\Models\Kelas;
use App\Models\JamPelajaran;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class JadwalKelasController extends Controller
{
    public function index()
    {
        $jadwal = JadwalKelas::with([
            'kelas',
            'jamPelajaran',
            'mataPelajaran'
        ])->orderBy('hari')->get();

        return view('admin.jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        return view('admin.jadwal.create', [
            'kelas' => Kelas::orderBy('nama_kelas')->get(),
            'jam'   => JamPelajaran::orderBy('jam_ke')->get(),
            'mapel' => MataPelajaran::orderBy('nama_mapel')->get(),
            'hari'  => ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'          => 'required|exists:kelas,id',
            'hari'              => 'required',
            'jam_pelajaran_id'  => 'required|exists:jam_pelajaran,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
        ]);

        JadwalKelas::create($request->all());

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal kelas berhasil ditambahkan');
    }

    public function edit(JadwalKelas $jadwal)
    {
        return view('admin.jadwal.edit', [
            'jadwal' => $jadwal,
            'kelas'  => Kelas::orderBy('nama_kelas')->get(),
            'jam'    => JamPelajaran::orderBy('jam_ke')->get(),
            'mapel'  => MataPelajaran::orderBy('nama_mapel')->get(),
            'hari'   => ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'],
        ]);
    }

    public function update(Request $request, JadwalKelas $jadwal)
    {
        $request->validate([
            'kelas_id'          => 'required|exists:kelas,id',
            'hari'              => 'required',
            'jam_pelajaran_id'  => 'required|exists:jam_pelajaran,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
        ]);

        $jadwal->update($request->all());

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal kelas berhasil diperbarui');
    }

    public function destroy(JadwalKelas $jadwal)
    {
        $jadwal->delete();

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal kelas berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absen;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class AbsenController extends Controller
{
    public function index()
    {
        $absen = Absen::with(['siswa', 'kelas'])
            ->latest('tanggal')
            ->get();

        return view('admin.absen.index', compact('absen'));
    }

    public function create()
    {
        $siswa = Siswa::with('kelas')->get();
        $kelas = Kelas::all();

        return view('admin.absen.create', compact('siswa', 'kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'kelas_id' => 'required',
            'tanggal'  => 'required|date',
            'status'   => 'required',
        ]);

        Absen::create($request->all());

        return redirect()->route('absen.index')
            ->with('success', 'Data absensi berhasil disimpan');
    }

    public function destroy(Absen $absen)
    {
        $absen->delete();

        return back()->with('success', 'Data absensi dihapus');
    }
}

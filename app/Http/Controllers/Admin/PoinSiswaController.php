<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PoinSiswa;
use App\Models\Siswa;
use App\Models\Prestasi;
use App\Models\Pelanggaran;
use Illuminate\Http\Request;

class PoinSiswaController extends Controller
{
    public function index()
    {
        $data = PoinSiswa::with('siswa')->latest()->get();
        return view('admin.poin.index', compact('data'));
    }

    public function create()
    {
        return view('admin.poin.create', [
            'siswa' => Siswa::all(),
            'prestasi' => Prestasi::all(),
            'pelanggaran' => Pelanggaran::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'     => 'required',
            'jenis'        => 'required',
            'referensi_id' => 'required',
            'poin'         => 'required|integer',
            'tanggal'      => 'required|date',
        ]);

        PoinSiswa::create($request->all());

        return redirect()
            ->route('poin.index')
            ->with('success', 'Poin siswa berhasil ditambahkan');
    }
}
 
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JamPelajaran;
use Illuminate\Http\Request;

class JamPelajaranController extends Controller
{
    public function index()
    {
        $jam = JamPelajaran::orderBy('jam_ke')->get();
        return view('admin.jam.index', compact('jam'));
    }

    public function create()
    {
        return view('admin.jam.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jam_ke'         => 'required|integer',
            'waktu_mulai'    => 'required',
            'waktu_selesai'  => 'required',
            'keterangan'     => 'nullable|string',
        ]);

        JamPelajaran::create($request->all());

        return redirect()
            ->route('jam.index')
            ->with('success', 'Jam pelajaran berhasil ditambahkan');
    }

    public function edit(JamPelajaran $jam)
    {
        return view('admin.jam.edit', compact('jam'));
    }

    public function update(Request $request, JamPelajaran $jam)
    {
        $request->validate([
            'jam_ke'         => 'required|integer',
            'waktu_mulai'    => 'required',
            'waktu_selesai'  => 'required',
            'keterangan'     => 'nullable|string',
        ]);

        $jam->update($request->all());

        return redirect()
            ->route('jam.index')
            ->with('success', 'Jam pelajaran berhasil diperbarui');
    }

    public function destroy(JamPelajaran $jam)
    {
        $jam->delete();

        return redirect()
            ->route('jam.index')
            ->with('success', 'Jam pelajaran berhasil dihapus');
    }
}

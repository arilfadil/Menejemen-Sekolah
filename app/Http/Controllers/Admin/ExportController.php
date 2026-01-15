<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\PoinSiswa;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function index()
    {
        return view('admin.export.index');
    }

    public function siswa()
    {
        return $this->csv('siswa.csv', [
            ['NIS','Nama','Jenis Kelamin','Status'],
            ...Siswa::all()->map(fn($s) => [
                $s->nis, $s->nama, $s->jenis_kelamin, $s->status
            ])
        ]);
    }

    public function kelas()
    {
        return $this->csv('kelas.csv', [
            ['Nama Kelas','Wali Kelas'],
            ...Kelas::all()->map(fn($k) => [
                $k->nama_kelas, $k->wali_kelas
            ])
        ]);
    }

    public function poin()
    {
        return $this->csv('poin_siswa.csv', [
            ['Nama Siswa','Jenis','Poin','Tanggal'],
            ...PoinSiswa::with('siswa')->get()->map(fn($p) => [
                $p->siswa->nama,
                $p->jenis,
                $p->poin,
                $p->tanggal
            ])
        ]);
    }

    private function csv($filename, $rows)
    {
        return new StreamedResponse(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, 200, [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename"
        ]);
    }
}

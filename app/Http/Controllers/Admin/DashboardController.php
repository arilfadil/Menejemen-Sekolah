<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\PoinSiswa;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $topSiswa = DB::table('poin_siswa')
            ->join('siswa', 'siswa.id', '=', 'poin_siswa.siswa_id')
            ->select('siswa.nama', DB::raw('SUM(poin_siswa.poin) as total'))
            ->groupBy('siswa.nama')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $totalPrestasi = PoinSiswa::where('jenis', 'prestasi')->sum('poin');
        $totalPelanggaran = PoinSiswa::where('jenis', 'pelanggaran')->sum('poin');

        return view('admin.dashboard', [
            'totalSiswa' => Siswa::count(),
            'totalKelas' => Kelas::count(),
            'totalPoin'  => PoinSiswa::count(),
            'topSiswa'   => $topSiswa,
            'prestasi'   => $totalPrestasi,
            'pelanggaran'=> abs($totalPelanggaran),
        ]);
    }
}

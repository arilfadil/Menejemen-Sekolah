<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class LaporanPoinController extends Controller
{
    public function poin()
    {
        $data = Siswa::select(
                'siswa.nis',
                'siswa.nama',
                DB::raw('COALESCE(SUM(poin_siswa.poin),0) as total_poin')
            )
            ->leftJoin('poin_siswa','poin_siswa.siswa_id','=','siswa.id')
            ->groupBy('siswa.nis','siswa.nama')
            ->get();

        $pdf = Pdf::loadView('admin.laporan.poin', compact('data'));
        return $pdf->stream('laporan_poin_siswa.pdf');
    }
}

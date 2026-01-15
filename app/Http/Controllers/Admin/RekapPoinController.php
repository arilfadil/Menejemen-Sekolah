<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class RekapPoinController extends Controller
{
    public function index()
    {
        $data = Siswa::select(
                'siswa.id',
                'siswa.nis',
                'siswa.nama',
                DB::raw('COALESCE(SUM(poin_siswa.poin),0) as total_poin')
            )
            ->leftJoin('poin_siswa', 'poin_siswa.siswa_id', '=', 'siswa.id')
            ->groupBy('siswa.id','siswa.nis','siswa.nama')
            ->orderBy('total_poin','desc')
            ->get();

        return view('admin.rekap_poin.index', compact('data'));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'kelas_id',
        'keterangan',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}

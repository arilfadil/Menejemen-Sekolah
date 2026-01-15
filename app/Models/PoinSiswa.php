<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoinSiswa extends Model
{
    protected $table = 'poin_siswa';

    protected $fillable = [
        'siswa_id',
        'jenis',
        'referensi_id',
        'poin',
        'tanggal',
        'keterangan'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}

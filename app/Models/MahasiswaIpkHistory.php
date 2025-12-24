<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MahasiswaIpkHistory extends Model
{
    protected $table = 'mahasiswa_ipk_history';

    protected $fillable = [
        'mahasiswa_id',
        'semester',
        'tahun_akademik',
        'ips',
        'ipk',
        'sks_semester',
        'sks_kumulatif',
        'sks_lulus',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}

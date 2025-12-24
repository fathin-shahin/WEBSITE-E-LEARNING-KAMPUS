<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MahasiswaHealthRecord extends Model
{
    protected $table = 'mahasiswa_health_records';

    protected $fillable = [
        'mahasiswa_id',
        'golongan_darah',
        'rhesus',
        'tinggi_badan',
        'berat_badan',
        'alergi',
        'kontak_darurat_nama',
        'kontak_darurat_hubungan',
        'kontak_darurat_telepon',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}

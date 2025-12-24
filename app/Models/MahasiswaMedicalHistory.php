<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MahasiswaMedicalHistory extends Model
{
    protected $table = 'mahasiswa_medical_history';

    protected $fillable = [
        'mahasiswa_id',
        'jenis_penyakit',
        'tanggal_diagnosa',
        'keterangan',
        'status',
        'dokter_penanganan',
        'rumah_sakit',
    ];

    protected $casts = [
        'tanggal_diagnosa' => 'date',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}

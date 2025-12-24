<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';
    
    protected $fillable = [
        'user_id',
        'nidn',
        'nip',
        'fakultas_id',
        'program_studi_id',
        'jabatan_akademik',
        'jabatan_struktural',
        'status_kepegawaian',
        'pendidikan_terakhir',
        'universitas_pendidikan',
        'bidang_keahlian',
        'tanggal_mulai_mengajar',
        'alamat',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
    ];

    protected $casts = [
        'tanggal_mulai_mengajar' => 'date',
        'tanggal_lahir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class);
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class);
    }
}

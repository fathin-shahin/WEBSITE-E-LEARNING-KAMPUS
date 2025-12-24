<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    
    protected $fillable = [
        'user_id',
        'nim',
        'program_studi_id',
        'fakultas_id',
        'angkatan',
        'status',
        'tanggal_masuk',
        'tanggal_lulus',
        'dosen_wali_id',
        'alamat',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'nama_orang_tua',
        'telepon_orang_tua',
        'file_ijazah',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_lahir' => 'date',
        'tanggal_lulus' => 'date',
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

    public function dosenWali()
    {
        return $this->belongsTo(Dosen::class, 'dosen_wali_id');
    }

    public function healthRecord()
    {
        return $this->hasOne(MahasiswaHealthRecord::class);
    }

    public function ipkHistory()
    {
        return $this->hasMany(MahasiswaIpkHistory::class);
    }

    public function medicalHistory()
    {
        return $this->hasMany(MahasiswaMedicalHistory::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }
}

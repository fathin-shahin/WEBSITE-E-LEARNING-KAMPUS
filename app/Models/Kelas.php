<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'mata_kuliah_id',
        'dosen_id',
        'kode_kelas',
        'tahun_akademik',
        'semester',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruangan',
        'kapasitas',
    ];

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }

    // Helper methods for capacity management
    public function getEnrolledCountAttribute()
    {
        return $this->krs()->count();
    }

    public function getIsFullAttribute()
    {
        return $this->enrolled_count >= $this->kapasitas;
    }

    public function getAvailableSeatsAttribute()
    {
        return max(0, $this->kapasitas - $this->enrolled_count);
    }
}

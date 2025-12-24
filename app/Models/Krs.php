<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    protected $table = 'krs';

    protected $fillable = [
        'mahasiswa_id',
        'kelas_id',
        'tahun_akademik',
        'semester',
        'status',
        'tanggal_pengambilan',
        'tanggal_persetujuan',
        'disetujui_oleh',
    ];

    protected $casts = [
        'tanggal_pengambilan' => 'date',
        'tanggal_persetujuan' => 'date',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function approver()
    {
        return $this->belongsTo(Dosen::class, 'disetujui_oleh');
    }

    // Scopes
    public function scopeForSemester($query, $tahunAkademik, $semester)
    {
        return $query->where('tahun_akademik', $tahunAkademik)
                     ->where('semester', $semester);
    }

    // Helper method to get total SKS for a mahasiswa in a specific semester
    public static function getTotalSksForSemester($mahasiswaId, $tahunAkademik, $semester)
    {
        return static::with('kelas.mataKuliah')
            ->where('mahasiswa_id', $mahasiswaId)
            ->forSemester($tahunAkademik, $semester)
            ->get()
            ->sum(function ($krs) {
                return $krs->kelas->mataKuliah->sks;
            });
    }
}

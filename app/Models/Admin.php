<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin';
    
    protected $fillable = [
        'user_id',
        'nik',
        'nip',
        'jabatan',
        'departemen',
        'status_kepegawaian',
        'tanggal_mulai_kerja',
        'alamat',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
    ];

    protected $casts = [
        'tanggal_mulai_kerja' => 'date',
        'tanggal_lahir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MahasiswaExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Mahasiswa::with('user')->get();
    }

    public function headings(): array
    {
        return [
            'NIM',
            'Nama Lengkap',
            'Email',
            'Program Studi',
            'Fakultas',
            'Angkatan',
            'Status',
            'Jenis Kelamin'
        ];
    }

    public function map($mahasiswa): array
    {
        return [
            $mahasiswa->nim,
            $mahasiswa->user->name,
            $mahasiswa->user->email,
            $mahasiswa->program_studi,
            $mahasiswa->fakultas,
            $mahasiswa->angkatan,
            $mahasiswa->status,
            $mahasiswa->jenis_kelamin,
        ];
    }
}

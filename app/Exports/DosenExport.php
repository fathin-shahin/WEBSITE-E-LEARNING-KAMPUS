<?php

namespace App\Exports;

use App\Models\Dosen;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DosenExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Dosen::with('user')->get();
    }

    public function headings(): array
    {
        return [
            'NIDN',
            'NIP',
            'Nama Lengkap',
            'Email',
            'Program Studi',
            'Fakultas',
            'Status Kepegawaian',
            'Keahlian',
            'Pendidikan Terakhir'
        ];
    }

    public function map($dosen): array
    {
        return [
            $dosen->nidn,
            $dosen->nip,
            $dosen->user->name,
            $dosen->user->email,
            $dosen->programStudi->nama ?? '-',
            $dosen->fakultas->nama ?? '-',
            $dosen->status_kepegawaian,
            $dosen->bidang_keahlian,
            $dosen->pendidikan_terakhir,
        ];
    }
}

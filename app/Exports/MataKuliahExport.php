<?php

namespace App\Exports;

use App\Models\MataKuliah;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MataKuliahExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return MataKuliah::orderBy('kode_mk')->get();
    }

    public function headings(): array
    {
        return [
            'Kode MK',
            'Nama Mata Kuliah',
            'SKS',
            'Semester',
            'Program Studi',
            'Fakultas',
            'Jenis',
            'Deskripsi',
        ];
    }

    public function map($mataKuliah): array
    {
        return [
            $mataKuliah->kode_mk,
            $mataKuliah->nama_mk,
            $mataKuliah->sks,
            $mataKuliah->semester,
            $mataKuliah->program_studi,
            $mataKuliah->fakultas,
            ucfirst($mataKuliah->jenis),
            $mataKuliah->deskripsi,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}

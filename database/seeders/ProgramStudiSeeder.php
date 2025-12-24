<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProgramStudi;
use App\Models\Fakultas;

class ProgramStudiSeeder extends Seeder
{
    public function run(): void
    {
        $ft = Fakultas::where('kode', 'FT')->first();
        $fe = Fakultas::where('kode', 'FE')->first();
        
        $programStudi = [
            // Fakultas Teknik
            ['fakultas_id' => $ft->id, 'kode' => 'TI', 'nama' => 'Teknik Informatika', 'jenjang' => 'S1', 'is_active' => true],
            ['fakultas_id' => $ft->id, 'kode' => 'SI', 'nama' => 'Sistem Informasi', 'jenjang' => 'S1', 'is_active' => true],
            ['fakultas_id' => $ft->id, 'kode' => 'TE', 'nama' => 'Teknik Elektro', 'jenjang' => 'S1', 'is_active' => true],
            ['fakultas_id' => $ft->id, 'kode' => 'TM', 'nama' => 'Teknik Mesin', 'jenjang' => 'S1', 'is_active' => true],
            
            // Fakultas Ekonomi
            ['fakultas_id' => $fe->id, 'kode' => 'MJ', 'nama' => 'Manajemen', 'jenjang' => 'S1', 'is_active' => true],
            ['fakultas_id' => $fe->id, 'kode' => 'AK', 'nama' => 'Akuntansi', 'jenjang' => 'S1', 'is_active' => true],
        ];

        foreach ($programStudi as $ps) {
            ProgramStudi::create($ps);
        }
    }
}

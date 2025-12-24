<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fakultas;

class FakultasSeeder extends Seeder
{
    public function run(): void
    {
        $fakultas = [
            ['kode' => 'FT', 'nama' => 'Fakultas Teknik', 'is_active' => true],
            ['kode' => 'FE', 'nama' => 'Fakultas Ekonomi', 'is_active' => true],
            ['kode' => 'FHIS', 'nama' => 'Fakultas Hukum dan Ilmu Sosial', 'is_active' => true],
            ['kode' => 'FP', 'nama' => 'Fakultas Pertanian', 'is_active' => true],
        ];

        foreach ($fakultas as $f) {
            Fakultas::create($f);
        }
    }
}

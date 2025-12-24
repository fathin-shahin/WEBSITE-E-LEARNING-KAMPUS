<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $adminUser = User::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => bcrypt('1'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        \App\Models\Admin::create([
            'user_id' => $adminUser->id,
            'nik' => '1234567890',
            'jabatan' => 'Administrator Sistem',
            'departemen' => 'IT',
            'status_kepegawaian' => 'Tetap',
            'tanggal_mulai_kerja' => '2024-01-01',
            'jenis_kelamin' => 'L',
        ]);

        // Create Dosen User
        $dosenUser = User::create([
            'username' => 'dosen',
            'name' => 'Dr. Budi Santoso',
            'email' => 'dosen@example.com',
            'password' => bcrypt('1'),
            'role' => 'dosen',
            'is_active' => true,
        ]);

        \App\Models\Dosen::create([
            'user_id' => $dosenUser->id,
            'nidn' => '0123456789',
            'fakultas' => 'Teknik',
            'program_studi' => 'Informatika',
            'jabatan_akademik' => 'Lektor',
            'status_kepegawaian' => 'Dosen Tetap',
            'pendidikan_terakhir' => 'S3',
            'universitas_pendidikan' => 'Universitas Indonesia',
            'bidang_keahlian' => 'Sistem Informasi',
            'tanggal_mulai_mengajar' => '2020-01-01',
            'jenis_kelamin' => 'L',
        ]);

        // Create Mahasiswa User
        $mahasiswaUser = User::create([
            'username' => 'mahasiswa',
            'name' => 'Ahmad Rizki',
            'email' => 'mahasiswa@example.com',
            'password' => bcrypt('1'),
            'role' => 'mahasiswa',
            'is_active' => true,
        ]);

        \App\Models\Mahasiswa::create([
            'user_id' => $mahasiswaUser->id,
            'nim' => '2024001',
            'program_studi' => 'Informatika',
            'fakultas' => 'Teknik',
            'angkatan' => 2024,
            'status' => 'aktif',
            'tanggal_masuk' => '2024-08-01',
            'jenis_kelamin' => 'L',
        ]);
    }
}

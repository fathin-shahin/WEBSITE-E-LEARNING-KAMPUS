<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class MahasiswaBatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $startNim = 1462300002;
        $fakultasId = 1; // Fakultas Teknik
        $prodiId = 1;    // Teknik Informatika
        $dosenWaliId = 3; // Gerry Kusnanto

        DB::beginTransaction();

        try {
            for ($i = 1; $i <= 20; $i++) {
                $nim = (string) ($startNim + ($i - 1));
                
                // Create or Update User
                $user = User::updateOrCreate(
                    ['username' => $nim],
                    [
                        'name' => "User $i",
                        'email' => "user{$i}@student.untag-sby.ac.id",
                        'password' => Hash::make('password'),
                        'role' => 'mahasiswa',
                        'is_active' => true,
                    ]
                );

                // Create or Update Mahasiswa
                Mahasiswa::updateOrCreate(
                    ['nim' => $nim],
                    [
                        'user_id' => $user->id,
                        'program_studi_id' => $prodiId,
                        'fakultas_id' => $fakultasId,
                        'angkatan' => 2023,
                        'status' => 'Aktif',
                        'tanggal_masuk' => '2025-12-24',
                        'dosen_wali_id' => $dosenWaliId,
                        'jenis_kelamin' => 'L',
                        'telepon_orang_tua' => null,
                        'tempat_lahir' => 'Surabaya',
                        'tanggal_lahir' => '2025-12-24',
                        'alamat' => 'oke',
                        'file_ijazah' => null,
                    ]
                );
            }

            DB::commit();
            $this->command->info('Berhasil menambahkan/memperbarui 20 data mahasiswa.');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Gagal menambahkan data: ' . $e->getMessage());
        }
    }
}

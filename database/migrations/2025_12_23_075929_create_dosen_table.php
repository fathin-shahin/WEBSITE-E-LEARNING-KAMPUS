<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dosen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->string('nidn', 20)->unique();
            $table->string('nip', 20)->unique()->nullable();
            $table->string('fakultas');
            $table->string('program_studi');
            $table->enum('jabatan_akademik', ['Asisten Ahli', 'Lektor', 'Lektor Kepala', 'Profesor'])->nullable();
            $table->string('jabatan_struktural')->nullable();
            $table->enum('status_kepegawaian', ['PNS', 'Dosen Tetap', 'Dosen Tidak Tetap', 'Dosen Luar Biasa']);
            $table->enum('pendidikan_terakhir', ['S2', 'S3']);
            $table->string('universitas_pendidikan');
            $table->string('bidang_keahlian');
            $table->date('tanggal_mulai_mengajar');
            $table->text('alamat')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('agama')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosen');
    }
};

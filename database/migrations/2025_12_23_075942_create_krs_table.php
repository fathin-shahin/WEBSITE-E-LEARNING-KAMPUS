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
        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->onDelete('cascade');
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->string('tahun_akademik', 10);
            $table->enum('semester', ['ganjil', 'genap']);
            $table->enum('status', ['draft', 'diajukan', 'disetujui', 'ditolak'])->default('draft');
            $table->date('tanggal_pengambilan');
            $table->date('tanggal_persetujuan')->nullable();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('dosen')->onDelete('set null');
            $table->timestamps();
            
            $table->unique(['mahasiswa_id', 'kelas_id', 'tahun_akademik', 'semester'], 'krs_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('krs');
    }
};

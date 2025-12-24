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
        Schema::create('mahasiswa_medical_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->onDelete('cascade');
            $table->string('jenis_penyakit');
            $table->date('tanggal_diagnosa');
            $table->text('keterangan')->nullable();
            $table->enum('status', ['sembuh', 'dalam_perawatan', 'kronis'])->default('dalam_perawatan');
            $table->string('dokter_penanganan')->nullable();
            $table->string('rumah_sakit')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa_medical_history');
    }
};

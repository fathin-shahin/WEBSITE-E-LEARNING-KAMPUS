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
        Schema::create('mahasiswa_ipk_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->onDelete('cascade');
            $table->integer('semester');
            $table->string('tahun_akademik', 10);
            $table->decimal('ips', 3, 2);
            $table->decimal('ipk', 3, 2);
            $table->integer('sks_semester');
            $table->integer('sks_kumulatif');
            $table->integer('sks_lulus');
            $table->timestamps();
            
            $table->unique(['mahasiswa_id', 'semester', 'tahun_akademik'], 'mhs_ipk_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa_ipk_history');
    }
};

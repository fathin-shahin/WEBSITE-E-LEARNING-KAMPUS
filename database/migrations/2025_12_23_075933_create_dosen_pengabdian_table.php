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
        Schema::create('dosen_pengabdian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('dosen')->onDelete('cascade');
            $table->string('judul_kegiatan');
            $table->year('tahun');
            $table->string('lokasi');
            $table->string('mitra')->nullable();
            $table->string('sumber_dana')->nullable();
            $table->decimal('jumlah_dana', 15, 2)->nullable();
            $table->enum('status', ['proposal', 'berjalan', 'selesai'])->default('proposal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosen_pengabdian');
    }
};

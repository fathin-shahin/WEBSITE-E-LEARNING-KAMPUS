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
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('krs_id')->unique()->constrained('krs')->onDelete('cascade');
            $table->decimal('nilai_angka', 5, 2)->nullable();
            $table->enum('nilai_huruf', ['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E'])->nullable();
            $table->decimal('nilai_bobot', 3, 2)->nullable()->comment('Bobot 4.0 scale');
            $table->enum('status', ['lulus', 'tidak_lulus', 'belum_dinilai'])->default('belum_dinilai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};

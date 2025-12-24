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
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropColumn(['fakultas', 'program_studi']);
            $table->foreignId('fakultas_id')->nullable()->constrained('fakultas')->nullOnDelete();
            $table->foreignId('program_studi_id')->nullable()->constrained('program_studi')->nullOnDelete();
        });

        Schema::table('dosen', function (Blueprint $table) {
            $table->dropColumn(['fakultas', 'program_studi']);
            $table->foreignId('fakultas_id')->nullable()->constrained('fakultas')->nullOnDelete();
            $table->foreignId('program_studi_id')->nullable()->constrained('program_studi')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropForeign(['fakultas_id']);
            $table->dropForeign(['program_studi_id']);
            $table->dropColumn(['fakultas_id', 'program_studi_id']);
            $table->string('fakultas')->nullable();
            $table->string('program_studi')->nullable();
        });

        Schema::table('dosen', function (Blueprint $table) {
            $table->dropForeign(['fakultas_id']);
            $table->dropForeign(['program_studi_id']);
            $table->dropColumn(['fakultas_id', 'program_studi_id']);
            $table->string('fakultas')->nullable();
            $table->string('program_studi')->nullable();
        });
    }
};

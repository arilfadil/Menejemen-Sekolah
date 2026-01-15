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
    Schema::create('jadwal_kelas', function (Blueprint $table) {
        $table->id();

        $table->foreignId('kelas_id')
            ->constrained('kelas')
            ->cascadeOnDelete();

        $table->enum('hari', [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu'
        ]);

        $table->foreignId('jam_pelajaran_id')
            ->constrained('jam_pelajaran')
            ->cascadeOnDelete();

        $table->foreignId('mata_pelajaran_id')
            ->constrained('mata_pelajaran')
            ->cascadeOnDelete();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_kelas');
    }
};

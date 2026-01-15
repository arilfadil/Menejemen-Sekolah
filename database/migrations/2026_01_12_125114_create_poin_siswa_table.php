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
Schema::create('poin_siswa', function (Blueprint $table) {
    $table->id();

    $table->foreignId('siswa_id')
        ->constrained('siswa')
        ->cascadeOnDelete();

    $table->enum('jenis', ['prestasi', 'pelanggaran']);

    $table->unsignedBigInteger('referensi_id'); 
    // id prestasi / pelanggaran

    $table->integer('poin');
    $table->date('tanggal');
    $table->text('keterangan')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poin_siswa');
    }
};

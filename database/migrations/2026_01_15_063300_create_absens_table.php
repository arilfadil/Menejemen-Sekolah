<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('absens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->cascadeOnDelete();

            $table->foreignId('kelas_id')
                ->constrained('kelas')
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpa'])
                  ->default('hadir');

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique(['siswa_id', 'tanggal']); // 1 siswa 1 absen / hari
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absens');
    }
};

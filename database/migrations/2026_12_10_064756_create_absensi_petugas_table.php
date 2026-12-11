<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi_petugas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('petugas_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->string('status_kehadiran', 30)->default('Alpha');

            $table->string('status_ketersediaan', 30)->default('Tidak Tersedia');

            $table->timestamps();

            $table->unique(
                ['petugas_id', 'tanggal'],
                'absensi_petugas_tanggal_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_petugas');
    }
};
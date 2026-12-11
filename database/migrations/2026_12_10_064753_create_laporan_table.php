<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('titik_pantau_id')
                ->nullable()
                ->constrained('titik_pantau')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->string('judul', 200);
            $table->text('deskripsi');
            $table->string('foto_laporan')->nullable();

           $table->string('status', 30)
    ->default('Menunggu Verifikasi');

            $table->text('alasan_ditolak')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
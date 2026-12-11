<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('laporan_id')
                ->constrained('laporan')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('petugas_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('admin_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->text('catatan_tugas');
            $table->timestamp('tanggal_tugas')->useCurrent();
            $table->timestamp('tanggal_mulai')->nullable();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->string('foto_bukti_selesai')->nullable();
            $table->text('catatan_selesai')->nullable();
            $table->timestamps();

            $table->unique('laporan_id');
            $table->index(['petugas_id', 'tanggal_tugas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penugasan');
    }
};
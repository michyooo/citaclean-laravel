<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi_petugas', function (Blueprint $table) {
            $table->foreignId('titik_pantau_id')
                ->nullable()
                ->after('petugas_id')
                ->constrained('titik_pantau')
                ->nullOnDelete();

            $table->timestamp('waktu_absen')
                ->nullable()
                ->after('tanggal');

            $table->string('foto_absen')
                ->nullable()
                ->after('status_ketersediaan');

            $table->decimal('latitude', 10, 7)
                ->nullable()
                ->after('foto_absen');

            $table->decimal('longitude', 10, 7)
                ->nullable()
                ->after('latitude');

            $table->decimal('akurasi_gps', 10, 2)
                ->nullable()
                ->after('longitude');

            $table->decimal('jarak_meter', 10, 2)
                ->nullable()
                ->after('akurasi_gps');

            $table->string('alamat_lokasi', 500)
                ->nullable()
                ->after('jarak_meter');

            $table->boolean('is_lokasi_valid')
                ->default(false)
                ->after('alamat_lokasi');

            $table->string('ip_address', 45)
                ->nullable()
                ->after('is_lokasi_valid');

            $table->text('user_agent')
                ->nullable()
                ->after('ip_address');

            $table->index([
                'tanggal',
                'is_lokasi_valid',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('absensi_petugas', function (Blueprint $table) {
            $table->dropIndex([
                'tanggal',
                'is_lokasi_valid',
            ]);

            $table->dropForeign([
                'titik_pantau_id',
            ]);

            $table->dropColumn([
                'titik_pantau_id',
                'waktu_absen',
                'foto_absen',
                'latitude',
                'longitude',
                'akurasi_gps',
                'jarak_meter',
                'alamat_lokasi',
                'is_lokasi_valid',
                'ip_address',
                'user_agent',
            ]);
        });
    }
};
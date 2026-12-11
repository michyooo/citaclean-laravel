<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class AbsensiPetugas extends Model
{
    use HasFactory;

    protected $table = 'absensi_petugas';

    public const DAFTAR_KEHADIRAN = [
        'Hadir',
        'Izin',
        'Sakit',
        'Alpha',
    ];

    public const DAFTAR_KETERSEDIAAN = [
        'Tersedia',
        'Sedang Bertugas',
        'Tidak Tersedia',
    ];

    public const RADIUS_MAKSIMAL_METER = 300;

    public const AKURASI_MAKSIMAL_METER = 100;

    protected $fillable = [
        'petugas_id',
        'titik_pantau_id',
        'tanggal',
        'waktu_absen',
        'status_kehadiran',
        'status_ketersediaan',
        'foto_absen',
        'latitude',
        'longitude',
        'akurasi_gps',
        'jarak_meter',
        'alamat_lokasi',
        'is_lokasi_valid',
        'ip_address',
        'user_agent',
    ];

    protected $appends = [
        'foto_absen_url',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'waktu_absen' => 'datetime',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'akurasi_gps' => 'decimal:2',
            'jarak_meter' => 'decimal:2',
            'is_lokasi_valid' => 'boolean',
        ];
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function titikPantau(): BelongsTo
    {
        return $this->belongsTo(
            TitikPantau::class,
            'titik_pantau_id'
        );
    }

    public function getFotoAbsenUrlAttribute(): ?string
    {
        if (!$this->foto_absen) {
            return null;
        }

        return Storage::disk('public')->url(
            $this->foto_absen
        );
    }
}
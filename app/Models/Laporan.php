<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';

    public const STATUS_MENUNGGU = 'Menunggu Verifikasi';
    public const STATUS_VALID = 'Valid';
    public const STATUS_DITOLAK = 'Ditolak';
    public const STATUS_DIPROSES = 'Diproses';
    public const STATUS_SELESAI = 'Selesai';

    public const DAFTAR_STATUS = [
        self::STATUS_MENUNGGU,
        self::STATUS_VALID,
        self::STATUS_DITOLAK,
        self::STATUS_DIPROSES,
        self::STATUS_SELESAI,
    ];

    protected $fillable = [
        'user_id',
        'titik_pantau_id',
        'judul',
        'deskripsi',
        'foto_laporan',
        'status',
        'alasan_ditolak',
    ];

    protected $appends = [
        'foto_url',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function titikPantau(): BelongsTo
    {
        return $this->belongsTo(TitikPantau::class, 'titik_pantau_id');
    }

    public function penugasan(): HasOne
    {
        return $this->hasOne(Penugasan::class, 'laporan_id');
    }

    public function komentar(): HasMany
    {
        return $this->hasMany(Komentar::class, 'laporan_id');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'laporan_id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto_laporan) {
            return null;
        }

        return Storage::disk('public')->url($this->foto_laporan);
    }
}
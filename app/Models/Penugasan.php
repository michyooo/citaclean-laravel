<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Penugasan extends Model
{
    use HasFactory;

    protected $table = 'penugasan';

    protected $fillable = [
        'laporan_id',
        'petugas_id',
        'admin_id',
        'catatan_tugas',
        'tanggal_tugas',
        'tanggal_mulai',
        'tanggal_selesai',
        'foto_bukti_selesai',
        'catatan_selesai',
    ];

    protected $appends = [
        'foto_bukti_url',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_tugas' => 'datetime',
            'tanggal_mulai' => 'datetime',
            'tanggal_selesai' => 'datetime',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function getFotoBuktiUrlAttribute(): ?string
    {
        if (!$this->foto_bukti_selesai) {
            return null;
        }

        return Storage::disk('public')->url($this->foto_bukti_selesai);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TitikPantau extends Model
{
    use HasFactory;

    protected $table = 'titik_pantau';

    protected $fillable = [
        'nama_lokasi',
        'kecamatan',
        'deskripsi',
        'latitude',
        'longitude',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'titik_pantau_id');
    }
}
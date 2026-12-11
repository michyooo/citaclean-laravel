<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MateriEdukasi extends Model
{
    use HasFactory;

    protected $table = 'materi_edukasi';

    protected $fillable = [
        'admin_id',
        'judul',
        'konten',
        'gambar',
    ];

    protected $appends = [
        'gambar_url',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function getGambarUrlAttribute(): ?string
    {
        if (!$this->gambar) {
            return null;
        }

        return Storage::disk('public')->url($this->gambar);
    }
}
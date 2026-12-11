<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'no_hp',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'user_id');
    }

    public function absensiPetugas(): HasMany
    {
        return $this->hasMany(AbsensiPetugas::class, 'petugas_id');
    }

    public function penugasanSebagaiPetugas(): HasMany
    {
        return $this->hasMany(Penugasan::class, 'petugas_id');
    }

    public function penugasanSebagaiAdmin(): HasMany
    {
        return $this->hasMany(Penugasan::class, 'admin_id');
    }

    public function komentar(): HasMany
    {
        return $this->hasMany(Komentar::class, 'user_id');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'user_id');
    }

    public function materiEdukasi(): HasMany
    {
        return $this->hasMany(MateriEdukasi::class, 'admin_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    public function isMasyarakat(): bool
    {
        return $this->role === 'masyarakat';
    }
}
<?php

namespace Database\Seeders;

use App\Models\TitikPantau;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CitaCleanSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@citaclean.test'],
            [
                'nama' => 'Admin CitaClean',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'no_hp' => '081234567890',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@citaclean.test'],
            [
                'nama' => 'Petugas CitaClean',
                'password' => Hash::make('password123'),
                'role' => 'petugas',
                'no_hp' => '081234567891',
            ]
        );

        User::updateOrCreate(
            ['email' => 'masyarakat@citaclean.test'],
            [
                'nama' => 'Masyarakat CitaClean',
                'password' => Hash::make('password123'),
                'role' => 'masyarakat',
                'no_hp' => '081234567892',
            ]
        );

        TitikPantau::updateOrCreate(
            ['nama_lokasi' => 'Titik Pantau Citarum'],
            [
                'kecamatan' => 'Baleendah',
                'deskripsi' => 'Titik pantau awal untuk pengujian aplikasi CitaClean.',
                'latitude' => -7.0051000,
                'longitude' => 107.6259000,
            ]
        );
    }
}
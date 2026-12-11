<?php

use App\Http\Controllers\AbsensiPetugasController;
use App\Http\Controllers\AbsensiSayaController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MateriEdukasiController;
use App\Http\Controllers\TitikPantauController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\VerifikasiLaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/tambah', [LaporanController::class, 'create'])
        ->name('laporan.create');

    Route::post('/laporan', [LaporanController::class, 'store'])
        ->name('laporan.store');

    Route::get('/laporan/{laporan}', [LaporanController::class, 'show'])
        ->name('laporan.show');

    Route::get(
        '/laporan/{laporan}/edit',
        [LaporanController::class, 'edit']
    )->name('laporan.edit');

    Route::put(
        '/laporan/{laporan}',
        [LaporanController::class, 'update']
    )->name('laporan.update');

    Route::delete(
        '/laporan/{laporan}',
        [LaporanController::class, 'destroy']
    )->name('laporan.destroy');

    Route::get(
        '/titik-pantau',
        [TitikPantauController::class, 'index']
    )->name('titik.index');

    Route::get(
        '/edukasi',
        [MateriEdukasiController::class, 'index']
    )->name('edukasi.index');

    Route::get(
        '/edukasi/{edukasi}',
        [MateriEdukasiController::class, 'show']
    )->name('edukasi.show');

    Route::middleware('role:petugas')->group(function () {
        Route::get(
            '/absensi-saya',
            [AbsensiSayaController::class, 'index']
        )->name('absensi-saya.index');

        Route::post(
            '/absensi-saya',
            [AbsensiSayaController::class, 'store']
        )->name('absensi-saya.store');

        Route::get(
            '/tugas',
            [TugasController::class, 'index']
        )->name('tugas.index');

        Route::get(
            '/tugas/{laporan}',
            [TugasController::class, 'show']
        )->name('tugas.show');

        Route::patch(
            '/tugas/{laporan}/mulai',
            [TugasController::class, 'mulai']
        )->name('tugas.mulai');

        Route::patch(
            '/tugas/{laporan}/selesai',
            [TugasController::class, 'selesai']
        )->name('tugas.selesai');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/akun', [AkunController::class, 'index'])
            ->name('akun.index');

        Route::post('/akun', [AkunController::class, 'store'])
            ->name('akun.store');

        Route::put(
            '/akun/{user}',
            [AkunController::class, 'update']
        )->name('akun.update');

        Route::delete(
            '/akun/{user}',
            [AkunController::class, 'destroy']
        )->name('akun.destroy');

        Route::get(
            '/absensi-petugas',
            [AbsensiPetugasController::class, 'index']
        )->name('absensi.index');

        Route::patch(
            '/laporan/{laporan}/verifikasi',
            [VerifikasiLaporanController::class, 'verifikasi']
        )->name('laporan.verifikasi');

        Route::post(
            '/laporan/{laporan}/tugaskan',
            [VerifikasiLaporanController::class, 'tugaskan']
        )->name('laporan.tugaskan');

        Route::post(
            '/titik-pantau',
            [TitikPantauController::class, 'store']
        )->name('titik.store');

        Route::put(
            '/titik-pantau/{titik}',
            [TitikPantauController::class, 'update']
        )->name('titik.update');

        Route::delete(
            '/titik-pantau/{titik}',
            [TitikPantauController::class, 'destroy']
        )->name('titik.destroy');

        Route::post(
            '/edukasi',
            [MateriEdukasiController::class, 'store']
        )->name('edukasi.store');

        Route::put(
            '/edukasi/{edukasi}',
            [MateriEdukasiController::class, 'update']
        )->name('edukasi.update');

        Route::delete(
            '/edukasi/{edukasi}',
            [MateriEdukasiController::class, 'destroy']
        )->name('edukasi.destroy');
    });
});
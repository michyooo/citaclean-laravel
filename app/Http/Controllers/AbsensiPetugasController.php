<?php

namespace App\Http\Controllers;

use App\Models\AbsensiPetugas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbsensiPetugasController extends Controller
{
    public function index(Request $request): View
    {
        $tanggal = $request->input(
            'tanggal',
            today()->format('Y-m-d')
        );

        $statusLokasi = $request->input('lokasi');

        $query = AbsensiPetugas::query()
            ->with([
                'petugas:id,nama,email,no_hp',
                'titikPantau:id,nama_lokasi,kecamatan,latitude,longitude',
            ])
            ->whereDate('tanggal', $tanggal)
            ->latest('waktu_absen')
            ->latest('id');

        if ($statusLokasi === 'valid') {
            $query->where('is_lokasi_valid', true);
        }

        if ($statusLokasi === 'tidak_valid') {
            $query->where('is_lokasi_valid', false);
        }

        $absensi = $query->get();

        $jumlahHadir = $absensi
            ->where('status_kehadiran', 'Hadir')
            ->count();

        $jumlahTersedia = $absensi
            ->where('status_ketersediaan', 'Tersedia')
            ->count();

        $jumlahBertugas = $absensi
            ->where(
                'status_ketersediaan',
                'Sedang Bertugas'
            )
            ->count();

        return view('absensi.index', compact(
            'absensi',
            'tanggal',
            'jumlahHadir',
            'jumlahTersedia',
            'jumlahBertugas'
        ));
    }
}
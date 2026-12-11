<?php

namespace App\Http\Controllers;

use App\Models\AbsensiPetugas;
use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $query = Laporan::query();

        if ($user->isMasyarakat()) {
            $query->where('user_id', $user->id);
        }

        if ($user->isPetugas()) {
            $query->whereHas(
                'penugasan',
                function ($penugasan) use ($user) {
                    $penugasan->where(
                        'petugas_id',
                        $user->id
                    );
                }
            );
        }

        $jumlahStatus = (clone $query)
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $ringkasan = [];

        foreach (Laporan::DAFTAR_STATUS as $status) {
            $ringkasan[$status] = (int) (
                $jumlahStatus[$status] ?? 0
            );
        }

        $absensiHariIni = collect();
        $absensiPetugasHariIni = null;

        if ($user->isAdmin()) {
            $absensiHariIni = AbsensiPetugas::query()
                ->with([
                    'petugas:id,nama',
                    'titikPantau:id,nama_lokasi',
                ])
                ->whereDate('tanggal', today())
                ->latest('waktu_absen')
                ->get();
        }

        if ($user->isPetugas()) {
            $absensiPetugasHariIni =
                AbsensiPetugas::query()
                    ->with('titikPantau')
                    ->where('petugas_id', $user->id)
                    ->whereDate('tanggal', today())
                    ->first();
        }

        return view('dashboard', compact(
            'user',
            'ringkasan',
            'absensiHariIni',
            'absensiPetugasHariIni'
        ));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\AbsensiPetugas;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Penugasan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VerifikasiLaporanController extends Controller
{
    public function verifikasi(
        Request $request,
        Laporan $laporan
    ): RedirectResponse {
        $validated = $request->validate([
            'hasil' => [
                'required',
                Rule::in([
                    'Valid',
                    'Ditolak',
                ]),
            ],

            'alasan_ditolak' => [
                Rule::requiredIf(
                    $request->input('hasil') === 'Ditolak'
                ),
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'hasil.required' =>
                'Hasil verifikasi wajib dipilih.',

            'hasil.in' =>
                'Hasil verifikasi tidak valid.',

            'alasan_ditolak.required' =>
                'Alasan penolakan wajib diisi.',

            'alasan_ditolak.max' =>
                'Alasan penolakan maksimal 2.000 karakter.',
        ]);

        if (
            $laporan->status
            !== Laporan::STATUS_MENUNGGU
        ) {
            return redirect()
                ->route('laporan.show', $laporan)
                ->with(
                    'error',
                    'Laporan ini sudah pernah diverifikasi.'
                );
        }

        DB::transaction(function () use (
            $laporan,
            $validated
        ): void {
            if ($validated['hasil'] === 'Valid') {
                $laporan->update([
                    'status' => Laporan::STATUS_VALID,
                    'alasan_ditolak' => null,
                ]);

                Notifikasi::create([
                    'user_id' => $laporan->user_id,
                    'laporan_id' => $laporan->id,
                    'pesan' => 'Laporan "'
                        .$laporan->judul
                        .'" dinyatakan valid oleh admin.',
                    'is_read' => false,
                ]);

                return;
            }

            $laporan->update([
                'status' => Laporan::STATUS_DITOLAK,
                'alasan_ditolak' =>
                    $validated['alasan_ditolak'],
            ]);

            Notifikasi::create([
                'user_id' => $laporan->user_id,
                'laporan_id' => $laporan->id,
                'pesan' => 'Laporan "'
                    .$laporan->judul
                    .'" ditolak. Alasan: '
                    .$validated['alasan_ditolak'],
                'is_read' => false,
            ]);
        });

        $pesan = $validated['hasil'] === 'Valid'
            ? 'Laporan dinyatakan valid. Silakan pilih petugas yang tersedia.'
            : 'Laporan berhasil ditolak.';

        return redirect()
            ->route('laporan.show', $laporan)
            ->with('success', $pesan);
    }

    public function tugaskan(
        Request $request,
        Laporan $laporan
    ): RedirectResponse {
        $validated = $request->validate([
            'petugas_id' => [
                'required',
                'integer',

                Rule::exists('users', 'id')
                    ->where(
                        fn ($query) =>
                            $query->where('role', 'petugas')
                    ),
            ],

            'catatan_tugas' => [
                'required',
                'string',
                'max:2000',
            ],
        ], [
            'petugas_id.required' =>
                'Petugas wajib dipilih.',

            'petugas_id.exists' =>
                'Petugas yang dipilih tidak valid.',

            'catatan_tugas.required' =>
                'Detail penugasan wajib diisi.',

            'catatan_tugas.max' =>
                'Detail penugasan maksimal 2.000 karakter.',
        ]);

        if ($laporan->status !== Laporan::STATUS_VALID) {
            return redirect()
                ->route('laporan.show', $laporan)
                ->with(
                    'error',
                    'Hanya laporan berstatus Valid yang dapat ditugaskan.'
                );
        }

        if ($laporan->penugasan()->exists()) {
            return redirect()
                ->route('laporan.show', $laporan)
                ->with(
                    'error',
                    'Laporan ini sudah memiliki petugas.'
                );
        }

        $petugas = User::query()
            ->whereKey($validated['petugas_id'])
            ->where('role', 'petugas')
            ->firstOrFail();

        $absensi = AbsensiPetugas::query()
    ->where('petugas_id', $petugas->id)
    ->whereDate('tanggal', today())
    ->where('status_kehadiran', 'Hadir')
    ->where('status_ketersediaan', 'Tersedia')
    ->where('is_lokasi_valid', true)
    ->first();

        if (!$absensi) {
            return redirect()
                ->route('laporan.show', $laporan)
                ->with(
                    'error',
                    'Petugas sudah tidak tersedia. Silakan pilih petugas lain.'
                );
        }

        DB::transaction(function () use (
            $laporan,
            $petugas,
            $absensi,
            $validated
        ): void {
            Penugasan::create([
                'laporan_id' => $laporan->id,
                'petugas_id' => $petugas->id,
                'admin_id' => auth()->id(),
                'catatan_tugas' =>
                    $validated['catatan_tugas'],
                'tanggal_tugas' => now(),
            ]);

            $laporan->update([
                'status' => Laporan::STATUS_DIPROSES,
            ]);

            $absensi->update([
                'status_ketersediaan' =>
                    'Sedang Bertugas',
            ]);

            Notifikasi::create([
                'user_id' => $petugas->id,
                'laporan_id' => $laporan->id,
                'pesan' => 'Tugas baru: "'
                    .$laporan->judul
                    .'". Silakan buka menu Tugas Saya.',
                'is_read' => false,
            ]);

            Notifikasi::create([
                'user_id' => $laporan->user_id,
                'laporan_id' => $laporan->id,
                'pesan' => 'Laporan "'
                    .$laporan->judul
                    .'" sedang diproses oleh petugas.',
                'is_read' => false,
            ]);
        });

        return redirect()
            ->route('laporan.show', $laporan)
            ->with(
                'success',
                'Petugas berhasil ditugaskan. Status laporan berubah menjadi Diproses.'
            );
    }
}

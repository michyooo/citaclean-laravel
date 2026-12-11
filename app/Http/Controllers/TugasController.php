<?php

namespace App\Http\Controllers;

use App\Models\AbsensiPetugas;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Penugasan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TugasController extends Controller
{
    public function index(): View
    {
        $tugas = Penugasan::query()
            ->with([
                'laporan:id,judul,status,titik_pantau_id',
                'laporan.titikPantau:id,nama_lokasi,kecamatan',
            ])
            ->where('petugas_id', auth()->id())
            ->orderByDesc('tanggal_tugas')
            ->get();

        return view('tugas.index', compact('tugas'));
    }

    public function show(Laporan $laporan): View
    {
        $penugasan = $this->getPenugasanPetugas($laporan);

        $penugasan->load([
            'laporan.user:id,nama',
            'laporan.titikPantau',
            'admin:id,nama',
            'petugas:id,nama',
        ]);

        return view('tugas.show', compact(
            'laporan',
            'penugasan'
        ));
    }

    public function mulai(Laporan $laporan): RedirectResponse
    {
        $penugasan = $this->getPenugasanPetugas($laporan);

        if ($laporan->status !== Laporan::STATUS_DIPROSES) {
            return redirect()
                ->route('tugas.show', $laporan)
                ->with(
                    'error',
                    'Tugas tidak dapat dimulai karena status laporan bukan Diproses.'
                );
        }

        if ($penugasan->tanggal_mulai) {
            return redirect()
                ->route('tugas.show', $laporan)
                ->with(
                    'error',
                    'Tugas ini sudah mulai dikerjakan.'
                );
        }

        $penugasan->update([
            'tanggal_mulai' => now(),
        ]);

        return redirect()
            ->route('tugas.show', $laporan)
            ->with(
                'success',
                'Pengerjaan tugas berhasil dimulai.'
            );
    }

    public function selesai(
        Request $request,
        Laporan $laporan
    ): RedirectResponse {
        $penugasan = $this->getPenugasanPetugas($laporan);

        if ($laporan->status !== Laporan::STATUS_DIPROSES) {
            return redirect()
                ->route('tugas.show', $laporan)
                ->with(
                    'error',
                    'Tugas ini sudah selesai atau tidak dapat diperbarui.'
                );
        }

        if (!$penugasan->tanggal_mulai) {
            return redirect()
                ->route('tugas.show', $laporan)
                ->with(
                    'error',
                    'Klik Mulai Pengerjaan sebelum menyelesaikan tugas.'
                );
        }

        $validated = $request->validate([
            'bukti' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'catatan_selesai' => [
                'required',
                'string',
                'max:2000',
            ],
        ], [
            'bukti.required' =>
                'Foto bukti penyelesaian wajib diunggah.',

            'bukti.image' =>
                'Berkas bukti harus berupa gambar.',

            'bukti.mimes' =>
                'Foto bukti harus berformat JPG, PNG, atau WebP.',

            'bukti.max' =>
                'Ukuran foto bukti maksimal 2 MB.',

            'catatan_selesai.required' =>
                'Catatan penyelesaian wajib diisi.',

            'catatan_selesai.max' =>
                'Catatan penyelesaian maksimal 2.000 karakter.',
        ]);

        $pathBukti = $request
            ->file('bukti')
            ->store('bukti-penyelesaian', 'public');

        DB::transaction(function () use (
            $penugasan,
            $laporan,
            $validated,
            $pathBukti
        ): void {
            $penugasan->update([
                'foto_bukti_selesai' => $pathBukti,
                'catatan_selesai' => $validated['catatan_selesai'],
                'tanggal_selesai' => now(),
            ]);

            $laporan->update([
                'status' => Laporan::STATUS_SELESAI,
            ]);

            AbsensiPetugas::query()
                ->where('petugas_id', auth()->id())
                ->whereDate('tanggal', today())
                ->update([
                    'status_ketersediaan' => 'Tersedia',
                ]);

            Notifikasi::create([
                'user_id' => $laporan->user_id,
                'laporan_id' => $laporan->id,
                'pesan' => 'Laporan "'.$laporan->judul
                    .'" telah selesai ditangani.',
                'is_read' => false,
            ]);
        });

        return redirect()
            ->route('tugas.show', $laporan)
            ->with(
                'success',
                'Bukti berhasil dikirim dan laporan dinyatakan selesai.'
            );
    }

    private function getPenugasanPetugas(
        Laporan $laporan
    ): Penugasan {
        return Penugasan::query()
            ->where('laporan_id', $laporan->id)
            ->where('petugas_id', auth()->id())
            ->firstOrFail();
    }
}
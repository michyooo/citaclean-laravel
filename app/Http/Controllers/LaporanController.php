<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\TitikPantau;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $query = Laporan::query()
            ->with([
                'user:id,nama',
                'titikPantau:id,nama_lokasi,kecamatan',
            ])
            ->latest();

        if ($user->isMasyarakat()) {
            if ($request->boolean('milik_saya')) {
                $query->where('user_id', $user->id);
            } else {
                $query->where(function ($subQuery) use ($user) {
                    $subQuery
                        ->where('user_id', $user->id)
                        ->orWhereIn('status', [
                            Laporan::STATUS_VALID,
                            Laporan::STATUS_DIPROSES,
                            Laporan::STATUS_SELESAI,
                        ]);
                });
            }
        }

        if ($user->isAdmin() && $request->filled('status')) {
            if (in_array(
                $request->input('status'),
                Laporan::DAFTAR_STATUS,
                true
            )) {
                $query->where(
                    'status',
                    $request->input('status')
                );
            }
        }

        $laporan = $query->get();

        return view('laporan.index', compact(
            'laporan',
            'user'
        ));
    }

    public function create(): View
    {
        abort_unless(
            auth()->user()->isMasyarakat(),
            403,
            'Hanya masyarakat yang dapat membuat laporan.'
        );

        $titikPantau = TitikPantau::query()
            ->orderBy('nama_lokasi')
            ->get();

        return view('laporan.form', [
            'laporan' => null,
            'titikPantau' => $titikPantau,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(
            auth()->user()->isMasyarakat(),
            403,
            'Hanya masyarakat yang dapat membuat laporan.'
        );

        $validated = $this->validateData(
            $request,
            true
        );

        $foto = $request
            ->file('foto')
            ->store('laporan', 'public');

        Laporan::create([
            'user_id' => auth()->id(),
            'titik_pantau_id' => $validated['titik_pantau_id'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'foto_laporan' => $foto,
            'status' => Laporan::STATUS_MENUNGGU,
        ]);

        return redirect()
            ->route('laporan.index', ['milik_saya' => 1])
            ->with(
                'success',
                'Laporan berhasil disimpan dan menunggu verifikasi admin.'
            );
    }

    public function show(Laporan $laporan): View
{
    $user = auth()->user();

    $laporan->load([
        'user:id,nama',
        'titikPantau',
        'penugasan.petugas:id,nama',
        'penugasan.admin:id,nama',
        'komentar.user:id,nama',
    ]);

    if (
        $user->isMasyarakat()
        && $laporan->user_id !== $user->id
        && !in_array($laporan->status, [
            Laporan::STATUS_VALID,
            Laporan::STATUS_DIPROSES,
            Laporan::STATUS_SELESAI,
        ], true)
    ) {
        abort(404, 'Laporan tidak ditemukan.');
    }

    if ($user->isPetugas()) {
        $ditugaskan = $laporan->penugasan
            && $laporan->penugasan->petugas_id
                === $user->id;

        abort_unless(
            $ditugaskan,
            403,
            'Laporan ini bukan tugas kamu.'
        );
    }

    $petugasTersedia = collect();

    if (
        $user->isAdmin()
        && $laporan->status === Laporan::STATUS_VALID
        && !$laporan->penugasan
    ) {
        $petugasTersedia = \App\Models\User::query()
    ->select([
        'users.id',
        'users.nama',
    ])
    ->join(
        'absensi_petugas',
        'absensi_petugas.petugas_id',
        '=',
        'users.id'
    )
    ->where('users.role', 'petugas')
    ->whereDate(
        'absensi_petugas.tanggal',
        today()
    )
    ->where(
        'absensi_petugas.status_kehadiran',
        'Hadir'
    )
    ->where(
        'absensi_petugas.status_ketersediaan',
        'Tersedia'
    )
    ->where(
        'absensi_petugas.is_lokasi_valid',
        true
    )
    ->orderBy('users.nama')
    ->get();
    }

    return view('laporan.show', compact(
        'laporan',
        'petugasTersedia'
    ));
}

    public function edit(Laporan $laporan): View
    {
        $this->authorizeOwnerAndEditable($laporan);

        $titikPantau = TitikPantau::query()
            ->orderBy('nama_lokasi')
            ->get();

        return view('laporan.form', compact(
            'laporan',
            'titikPantau'
        ));
    }

    public function update(
        Request $request,
        Laporan $laporan
    ): RedirectResponse {
        $this->authorizeOwnerAndEditable($laporan);

        $validated = $this->validateData(
            $request,
            false
        );

        $data = [
            'titik_pantau_id' => $validated['titik_pantau_id'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'status' => Laporan::STATUS_MENUNGGU,
            'alasan_ditolak' => null,
        ];

        if ($request->hasFile('foto')) {
            if ($laporan->foto_laporan) {
                Storage::disk('public')->delete(
                    $laporan->foto_laporan
                );
            }

            $data['foto_laporan'] = $request
                ->file('foto')
                ->store('laporan', 'public');
        }

        $laporan->update($data);

        return redirect()
            ->route('laporan.show', $laporan)
            ->with(
                'success',
                'Laporan berhasil diperbarui dan dikirim ulang untuk verifikasi.'
            );
    }

    public function destroy(
        Laporan $laporan
    ): RedirectResponse {
        $this->authorizeOwnerAndEditable($laporan);

        if ($laporan->foto_laporan) {
            Storage::disk('public')->delete(
                $laporan->foto_laporan
            );
        }

        $laporan->delete();

        return redirect()
            ->route('laporan.index', ['milik_saya' => 1])
            ->with('success', 'Laporan berhasil dihapus.');
    }

    private function validateData(
        Request $request,
        bool $fotoWajib
    ): array {
        return $request->validate([
            'judul' => [
                'required',
                'string',
                'max:200',
            ],
            'titik_pantau_id' => [
                'required',
                'integer',
                'exists:titik_pantau,id',
            ],
            'deskripsi' => [
                'required',
                'string',
            ],
            'foto' => [
                $fotoWajib ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'judul.required' => 'Judul laporan wajib diisi.',
            'titik_pantau_id.required' => 'Titik pantau wajib dipilih.',
            'titik_pantau_id.exists' => 'Titik pantau tidak valid.',
            'deskripsi.required' => 'Deskripsi laporan wajib diisi.',
            'foto.required' => 'Foto bukti wajib diunggah.',
            'foto.image' => 'Berkas harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }

    private function authorizeOwnerAndEditable(
        Laporan $laporan
    ): void {
        abort_unless(
            auth()->user()->isMasyarakat()
                && $laporan->user_id === auth()->id()
                && in_array($laporan->status, [
                    Laporan::STATUS_MENUNGGU,
                    Laporan::STATUS_DITOLAK,
                ], true),
            403,
            'Laporan ini tidak dapat diubah.'
        );
    }
}
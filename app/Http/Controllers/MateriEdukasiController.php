<?php

namespace App\Http\Controllers;

use App\Models\MateriEdukasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MateriEdukasiController extends Controller
{
    public function index(Request $request): View
    {
        $materiEdit = null;

        if (
            auth()->user()->isAdmin()
            && $request->filled('edit')
        ) {
            $materiEdit = MateriEdukasi::findOrFail(
                $request->integer('edit')
            );
        }

        $materi = MateriEdukasi::query()
            ->with('admin:id,nama')
            ->latest()
            ->get();

        return view('edukasi.index', compact(
            'materi',
            'materiEdit'
        ));
    }

    public function show(MateriEdukasi $edukasi): View
    {
        $edukasi->load('admin:id,nama');

        return view('edukasi.show', compact('edukasi'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        $gambar = $request->hasFile('gambar')
            ? $request->file('gambar')->store('edukasi', 'public')
            : null;

        MateriEdukasi::create([
            'admin_id' => auth()->id(),
            'judul' => $validated['judul'],
            'konten' => $validated['konten'],
            'gambar' => $gambar,
        ]);

        return redirect()
            ->route('edukasi.index')
            ->with('success', 'Materi edukasi berhasil ditambahkan.');
    }

    public function update(
        Request $request,
        MateriEdukasi $edukasi
    ): RedirectResponse {
        $validated = $this->validateData($request);

        $data = [
            'judul' => $validated['judul'],
            'konten' => $validated['konten'],
        ];

        if ($request->hasFile('gambar')) {
            if ($edukasi->gambar) {
                Storage::disk('public')->delete($edukasi->gambar);
            }

            $data['gambar'] = $request
                ->file('gambar')
                ->store('edukasi', 'public');
        }

        $edukasi->update($data);

        return redirect()
            ->route('edukasi.index')
            ->with('success', 'Materi edukasi berhasil diperbarui.');
    }

    public function destroy(
        MateriEdukasi $edukasi
    ): RedirectResponse {
        if ($edukasi->gambar) {
            Storage::disk('public')->delete($edukasi->gambar);
        }

        $edukasi->delete();

        return redirect()
            ->route('edukasi.index')
            ->with('success', 'Materi edukasi berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'judul' => [
                'required',
                'string',
                'max:200',
            ],
            'konten' => [
                'required',
                'string',
            ],
            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'konten.required' => 'Konten wajib diisi.',
            'gambar.image' => 'Berkas harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
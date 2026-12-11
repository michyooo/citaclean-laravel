<?php

namespace App\Http\Controllers;

use App\Models\TitikPantau;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TitikPantauController extends Controller
{
    public function index(Request $request): View
    {
        $titikEdit = null;

        if (
            auth()->user()->isAdmin()
            && $request->filled('edit')
        ) {
            $titikEdit = TitikPantau::findOrFail(
                $request->integer('edit')
            );
        }

        $titikPantau = TitikPantau::query()
            ->orderBy('nama_lokasi')
            ->get();

        return view('titik.index', compact(
            'titikPantau',
            'titikEdit'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        TitikPantau::create($this->validateData($request));

        return redirect()
            ->route('titik.index')
            ->with('success', 'Titik pantau berhasil ditambahkan.');
    }

    public function update(
        Request $request,
        TitikPantau $titik
    ): RedirectResponse {
        $titik->update($this->validateData($request));

        return redirect()
            ->route('titik.index')
            ->with('success', 'Titik pantau berhasil diperbarui.');
    }

    public function destroy(
        TitikPantau $titik
    ): RedirectResponse {
        if ($titik->laporan()->exists()) {
            return redirect()
                ->route('titik.index')
                ->with(
                    'error',
                    'Titik pantau tidak dapat dihapus karena sudah digunakan laporan.'
                );
        }

        $titik->delete();

        return redirect()
            ->route('titik.index')
            ->with('success', 'Titik pantau berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama_lokasi' => [
                'required',
                'string',
                'max:150',
            ],
            'kecamatan' => [
                'nullable',
                'string',
                'max:100',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],
            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],
        ], [
            'nama_lokasi.required' => 'Nama lokasi wajib diisi.',
            'latitude.required' => 'Latitude wajib diisi.',
            'latitude.numeric' => 'Latitude harus berupa angka.',
            'latitude.between' => 'Latitude harus berada antara -90 dan 90.',
            'longitude.required' => 'Longitude wajib diisi.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Longitude harus berada antara -180 dan 180.',
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\AbsensiPetugas;
use App\Models\TitikPantau;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AbsensiSayaController extends Controller
{
    public function index(): View
    {
        $absensiHariIni = AbsensiPetugas::query()
            ->with('titikPantau')
            ->where('petugas_id', auth()->id())
            ->whereDate('tanggal', today())
            ->first();

        $riwayat = AbsensiPetugas::query()
            ->with('titikPantau')
            ->where('petugas_id', auth()->id())
            ->latest('tanggal')
            ->latest('id')
            ->limit(30)
            ->get();

        $titikPantau = TitikPantau::query()
            ->orderBy('nama_lokasi')
            ->get();

        return view('absensi-saya.index', compact(
            'absensiHariIni',
            'riwayat',
            'titikPantau'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $sudahAbsen = AbsensiPetugas::query()
            ->where('petugas_id', auth()->id())
            ->whereDate('tanggal', today())
            ->exists();

        if ($sudahAbsen) {
            return redirect()
                ->route('absensi-saya.index')
                ->with(
                    'error',
                    'Kamu sudah melakukan absensi hari ini.'
                );
        }

        $validated = $request->validate([
            'titik_pantau_id' => [
                'required',
                'integer',
                'exists:titik_pantau,id',
            ],
            'foto_absen' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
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
            'akurasi_gps' => [
                'required',
                'numeric',
                'min:0',
                'max:10000',
            ],
            'alamat_lokasi' => [
                'nullable',
                'string',
                'max:500',
            ],
        ], [
            'titik_pantau_id.required' =>
                'Titik pantau wajib dipilih.',

            'foto_absen.required' =>
                'Foto kehadiran wajib diambil.',

            'foto_absen.image' =>
                'Berkas harus berupa gambar.',

            'foto_absen.mimes' =>
                'Foto harus berformat JPG, PNG, atau WebP.',

            'foto_absen.max' =>
                'Ukuran foto maksimal 2 MB.',

            'latitude.required' =>
                'Lokasi belum berhasil diperoleh.',

            'longitude.required' =>
                'Lokasi belum berhasil diperoleh.',

            'akurasi_gps.required' =>
                'Akurasi GPS tidak ditemukan.',
        ]);

        $titik = TitikPantau::findOrFail(
            $validated['titik_pantau_id']
        );

        $jarak = $this->hitungJarakMeter(
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            (float) $titik->latitude,
            (float) $titik->longitude
        );

        $akurasi = (float) $validated['akurasi_gps'];

        if (
            $akurasi
            > AbsensiPetugas::AKURASI_MAKSIMAL_METER
        ) {
            throw ValidationException::withMessages([
                'akurasi_gps' =>
                    'Akurasi GPS terlalu rendah. Akurasi saat ini '
                    .number_format($akurasi, 0)
                    .' meter, maksimal '
                    .AbsensiPetugas::AKURASI_MAKSIMAL_METER
                    .' meter. Pindah ke area terbuka dan ambil lokasi kembali.',
            ]);
        }

        if (
            $jarak
            > AbsensiPetugas::RADIUS_MAKSIMAL_METER
        ) {
            throw ValidationException::withMessages([
                'latitude' =>
                    'Lokasi kamu terlalu jauh dari titik pantau. '
                    .'Jarak terdeteksi '
                    .number_format($jarak, 0)
                    .' meter, maksimal '
                    .AbsensiPetugas::RADIUS_MAKSIMAL_METER
                    .' meter.',
            ]);
        }

        $foto = $request
            ->file('foto_absen')
            ->store('absensi-petugas', 'public');

        AbsensiPetugas::create([
            'petugas_id' => auth()->id(),
            'titik_pantau_id' => $titik->id,
            'tanggal' => today(),
            'waktu_absen' => now(),
            'status_kehadiran' => 'Hadir',
            'status_ketersediaan' => 'Tersedia',
            'foto_absen' => $foto,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'akurasi_gps' => round($akurasi, 2),
            'jarak_meter' => round($jarak, 2),
            'alamat_lokasi' =>
                $validated['alamat_lokasi'] ?? null,
            'is_lokasi_valid' => true,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr(
                (string) $request->userAgent(),
                0,
                1000
            ),
        ]);

        return redirect()
            ->route('absensi-saya.index')
            ->with(
                'success',
                'Absensi berhasil. Lokasi dan foto kehadiran telah disimpan.'
            );
    }

    private function hitungJarakMeter(
        float $latitudeAwal,
        float $longitudeAwal,
        float $latitudeTujuan,
        float $longitudeTujuan
    ): float {
        $radiusBumi = 6371000;

        $lat1 = deg2rad($latitudeAwal);
        $lat2 = deg2rad($latitudeTujuan);

        $selisihLat = deg2rad(
            $latitudeTujuan - $latitudeAwal
        );

        $selisihLon = deg2rad(
            $longitudeTujuan - $longitudeAwal
        );

        $a = sin($selisihLat / 2) ** 2
            + cos($lat1)
            * cos($lat2)
            * sin($selisihLon / 2) ** 2;

        $c = 2 * atan2(
            sqrt($a),
            sqrt(1 - $a)
        );

        return $radiusBumi * $c;
    }
}
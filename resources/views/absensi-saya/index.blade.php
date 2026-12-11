@extends('layouts.app')

@section('title', 'Absensi Saya - CitaClean')

@section('content')
    <div class="mb-4">
        <h3 class="mb-1">
            Absensi Saya
        </h3>

        <p class="text-muted mb-0">
            Ambil foto dan lokasi langsung di titik pantau.
        </p>
    </div>

    @if ($absensiHariIni)
        <div class="alert alert-success">
            Kamu sudah melakukan absensi hari ini pada
            <strong>
                {{ $absensiHariIni->waktu_absen?->format(
                    'd-m-Y H:i:s'
                ) }}
            </strong>.
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div
                            class="border rounded overflow-hidden"
                            style="max-width: 430px;"
                        >
                            <div
                                class="text-center p-2"
                                style="background: rgba(245, 245, 250, 0.96);"
                            >
                                <div class="fw-semibold">
                                    {{ $absensiHariIni->latitude }},
                                    {{ $absensiHariIni->longitude }}
                                </div>

                                <div class="small">
                                    {{ $absensiHariIni->titikPantau?->nama_lokasi }}
                                    @if ($absensiHariIni->titikPantau?->kecamatan)
                                        ,
                                        {{ $absensiHariIni->titikPantau->kecamatan }}
                                    @endif
                                </div>

                                <div class="small">
                                    {{ $absensiHariIni->waktu_absen?->format(
                                        'd-m-Y H:i:s'
                                    ) }}
                                </div>
                            </div>

                            @if ($absensiHariIni->foto_absen_url)
                                <img
                                    src="{{ $absensiHariIni->foto_absen_url }}"
                                    alt="Foto absensi"
                                    class="img-fluid w-100"
                                >
                            @endif
                        </div>
                    </div>

                    <div class="col-md-7">
                        <dl class="row mb-0">
                            <dt class="col-sm-5">Titik pantau</dt>

                            <dd class="col-sm-7">
                                {{ $absensiHariIni->titikPantau?->nama_lokasi }}
                            </dd>

                            <dt class="col-sm-5">Akurasi GPS</dt>

                            <dd class="col-sm-7">
                                {{ number_format(
                                    $absensiHariIni->akurasi_gps,
                                    0
                                ) }}
                                meter
                            </dd>

                            <dt class="col-sm-5">Jarak</dt>

                            <dd class="col-sm-7">
                                {{ number_format(
                                    $absensiHariIni->jarak_meter,
                                    0
                                ) }}
                                meter dari titik pantau
                            </dd>

                            <dt class="col-sm-5">Status lokasi</dt>

                            <dd class="col-sm-7">
                                @if ($absensiHariIni->is_lokasi_valid)
                                    <span class="badge text-bg-success">
                                        Lokasi Valid
                                    </span>
                                @else
                                    <span class="badge text-bg-danger">
                                        Lokasi Tidak Valid
                                    </span>
                                @endif
                            </dd>

                            <dt class="col-sm-5">Ketersediaan</dt>

                            <dd class="col-sm-7">
                                {{ $absensiHariIni->status_ketersediaan }}
                            </dd>

                            <dt class="col-sm-5">Peta</dt>

                            <dd class="col-sm-7">
                                <a
                                    href="https://www.google.com/maps?q={{ $absensiHariIni->latitude }},{{ $absensiHariIni->longitude }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Buka lokasi absensi
                                </a>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card mb-4">
            <div class="card-body p-4">
                <h5 class="mb-3">
                    Form Absensi Hari Ini
                </h5>

                @if ($titikPantau->isEmpty())
                    <div class="alert alert-warning">
                        Belum ada titik pantau. Hubungi admin terlebih dahulu.
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('absensi-saya.store') }}"
                    enctype="multipart/form-data"
                    id="formAbsensi"
                >
                    @csrf

                    <div class="mb-3">
                        <label
                            for="titik_pantau_id"
                            class="form-label"
                        >
                            Titik pantau tempat absensi
                        </label>

                        <select
                            id="titik_pantau_id"
                            name="titik_pantau_id"
                            class="form-select"
                            required
                        >
                            <option value="">
                                Pilih titik pantau
                            </option>

                            @foreach ($titikPantau as $titik)
                                <option
                                    value="{{ $titik->id }}"
                                    @selected(
                                        (int) old('titik_pantau_id')
                                            === $titik->id
                                    )
                                >
                                    {{ $titik->nama_lokasi }}

                                    @if ($titik->kecamatan)
                                        - {{ $titik->kecamatan }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label
                            for="foto_absen"
                            class="form-label"
                        >
                            Foto kehadiran di tempat
                        </label>

                        <input
                            type="file"
                            id="foto_absen"
                            name="foto_absen"
                            class="form-control"
                            accept="image/*"
                            capt*re="environment"
                 *          required
               *        >

                        <div class="form-text">
                            Gunakan kamera belakang dan pastikan lokasi sekitar terlihat.
                            Maksimal 2 MB.
                        </div>
                    </div>

                    <div
                        id="previewContainer"
                        class="mb-3 d-none"
                    >
                        <div
                            class="border rounded overflow-hidden"
                            style="max-width: 420px;"
                        >
                            <div
                                class="text-center p-2"
                                style="background: rgba(245, 245, 250, 0.96);"
                            >
                                <div
                                    id="previewKoordinat"
                                    class="fw-semibold"
                                >
                                    Koordinat belum diperoleh
                                </div>

                                <div
                                    id="previewAkurasi"
                                    class="small"
                                ></div>

                                <div
                                    id="previewWaktu"
                                    class="small"
                                ></div>
                            </div>

                            <img
                                id="previewFoto"
                                alt="Pratinjau foto absensi"
                                class="img-fluid w-100"
                            >
                        </div>
                    </div>

                    <input
                        type="hidden"
                        id="latitude"
                        name="latitude"
                        value="{{ old('latitude') }}"
                    >

                    <input
                        type="hidden"
                        id="longitude"
                        name="longitude"
                        value="{{ old('longitude') }}"
                    >

                    <input
                        type="hidden"
                        id="akurasi_gps"
                        name="akurasi_gps"
                        value="{{ old('akurasi_gps') }}"
                    >

                    <input
                        type="hidden"
                        id="alamat_lokasi"
                        name="alamat_lokasi"
                        value="{{ old('alamat_lokasi') }}"
                    >

                    <div
                        id="statusLokasi"
                        class="alert alert-secondary"
                        aria-live="polite"
                    >
                        Klik tombol “Ambil Lokasi” untuk mendapatkan posisi GPS.
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button
                            type="button"
                            id="btnLokasi"
                            class="btn btn-outline-primary"
                        >
                            Ambil Lokasi
                        </button>

                        <button
                            type="submit"
                            id="btnKirim"
                            class="btn btn-primary"
                            disabled
                        >
                            Kirim Absensi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <h5 class="mb-3">
                Riwayat Absensi
            </h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Titik Pantau</th>
                            <th>Jarak</th>
                            <th>Akurasi</th>
                            <th>Lokasi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($riwayat as $item)
                            <tr>
                                <td>
                                    {{ $item->waktu_absen
                                        ? $item->waktu_absen->format(
                                            'd-m-Y H:i:s'
                                        )
                                        : $item->tanggal->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $item->titikPantau?->nama_lokasi ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->jarak_meter !== null
                                        ? number_format($item->jarak_meter, 0).' m'
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $item->akurasi_gps !== null
                                        ? number_format($item->akurasi_gps, 0).' m'
                                        : '-' }}
                                </td>

                                <td>
                                    @if ($item->is_lokasi_valid)
                                        <span class="badge text-bg-success">
                                            Valid
                                        </span>
                                    @else
                                        <span class="badge text-bg-secondary">
                                            Data lama
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="5"
                                    class="text-center text-muted py-4"
                                >
                                    Belum ada riwayat absensi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formAbsensi');

    if (!form) {
        return;
    }

    const btnLokasi = document.getElementById('btnLokasi');
    const btnKirim = document.getElementById('btnKirim');
    const statusLokasi = document.getElementById('statusLokasi');
    const inputLatitude = document.getElementById('latitude');
    const inputLongitude = document.getElementById('longitude');
    const inputAkurasi = document.getElementById('akurasi_gps');
    const inputFoto = document.getElementById('foto_absen');
    const previewContainer = document.getElementById('previewContainer');
    const previewFoto = document.getElementById('previewFoto');
    const previewKoordinat = document.getElementById('previewKoordinat');
    const previewAkurasi = document.getElementById('previewAkurasi');
    const previewWaktu = document.getElementById('previewWaktu');

    let lokasiSiap = false;

    function perbaruiTombolKirim() {
        const fotoSiap = inputFoto.files.length > 0;
        const titikDipilih = document.getElementById(
            'titik_pantau_id'
        ).value !== '';

        btnKirim.disabled = !(
            lokasiSiap
            && fotoSiap
            && titikDipilih
        );
    }

    btnLokasi.addEventListener('click', function () {
        if (!navigator.geolocation) {
            statusLokasi.className = 'alert alert-danger';
            statusLokasi.textContent =
                'Browser tidak mendukung fitur lokasi.';
            return;
        }

        btnLokasi.disabled = true;
        btnLokasi.textContent = 'Mencari lokasi...';

        statusLokasi.className = 'alert alert-info';
        statusLokasi.textContent =
            'Sedang mendapatkan lokasi GPS dengan akurasi tinggi...';

        navigator.geolocation.getCurrentPosition(
            function (position) {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                const accuracy = position.coords.accuracy;

                inputLatitude.value = latitude.toFixed(7);
                inputLongitude.value = longitude.toFixed(7);
                inputAkurasi.value = accuracy.toFixed(2);

                previewKoordinat.textContent =
                    latitude.toFixed(7)
                    + ', '
                    + longitude.toFixed(7);

                previewAkurasi.textContent =
                    'Akurasi GPS: '
                    + Math.round(accuracy)
                    + ' meter';

                previewWaktu.textContent =
                    new Date().toLocaleString('id-ID');

                lokasiSiap = true;

                if (accuracy > 100) {
                    statusLokasi.className =
                        'alert alert-warning';

                    statusLokasi.textContent =
                        'Lokasi diperoleh, tetapi akurasi masih '
                        + Math.round(accuracy)
                        + ' meter. Maksimal 100 meter. '
                        + 'Pindah ke area terbuka lalu ambil lokasi kembali.';

                    lokasiSiap = false;
                } else {
                    statusLokasi.className =
                        'alert alert-success';

                    statusLokasi.textContent =
                        'Lokasi berhasil diperoleh. Akurasi '
                        + Math.round(accuracy)
                        + ' meter.';
                }

                btnLokasi.disabled = false;
                btnLokasi.textContent = 'Ambil Ulang Lokasi';

                perbaruiTombolKirim();
            },
            function (error) {
                let pesan =
                    'Lokasi gagal diperoleh. Aktifkan izin lokasi.';

                if (error.code === error.PERMISSION_DENIED) {
                    pesan =
                        'Izin lokasi ditolak. Izinkan lokasi pada pengaturan browser.';
                }

                if (error.code === error.POSITION_UNAVAILABLE) {
                    pesan =
                        'Posisi tidak tersedia. Aktifkan GPS dan coba di area terbuka.';
                }

                if (error.code === error.TIMEOUT) {
                    pesan =
                        'Pencarian lokasi terlalu lama. Silakan coba kembali.';
                }

                lokasiSiap = false;

                statusLokasi.className = 'alert alert-danger';
                statusLokasi.textContent = pesan;

                btnLokasi.disabled = false;
                btnLokasi.textContent = 'Coba Ambil Lokasi Lagi';

                perbaruiTombolKirim();
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    });

    inputFoto.addEventListener('change', function () {
        const file = inputFoto.files[0];

        if (!file) {
            previewContainer.classList.add('d-none');
            perbaruiTombolKirim();
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            inputFoto.value = '';
            previewContainer.classList.add('d-none');
            perbaruiTombolKirim();
            return;
        }

        previewFoto.src = URL.createObjectURL(file);
        previewContainer.classList.remove('d-none');

        previewWaktu.textContent =
            new Date().toLocaleString('id-ID');

        perbaruiTombolKirim();
    });

    document
        .getElementById('titik_pantau_id')
        .addEventListener('change', perbaruiTombolKirim);

    form.addEventListener('submit', function (event) {
        if (!lokasiSiap) {
            event.preventDefault();
            alert('Ambil lokasi terlebih dahulu.');
            return;
        }

        btnKirim.disabled = true;
        btnKirim.textContent = 'Mengirim Absensi...';
    });
});
</script>
@endpush
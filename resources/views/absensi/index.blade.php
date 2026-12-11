@extends('layouts.app')

@section('title', 'Monitoring Absensi - CitaClean')

@section('content')
    <div class="mb-4">
        <h3 class="mb-1">
            Monitoring Absensi Petugas
        </h3>

        <p class="text-muted mb-0">
            Petugas melakukan absensi sendiri menggunakan foto dan lokasi GPS.
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">
                        Hadir
                    </div>

                    <div class="fs-2 fw-semibold">
                        {{ $jumlahHadir }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">
                        Tersedia
                    </div>

                    <div class="fs-2 fw-semibold text-success">
                        {{ $jumlahTersedia }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">
                        Sedang Bertugas
                    </div>

                    <div class="fs-2 fw-semibold text-primary">
                        {{ $jumlahBertugas }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form
                method="GET"
                action="{{ route('absensi.index') }}"
                class="row g-3 align-items-end"
            >
                <div class="col-md-4">
                    <label
                        for="tanggal"
                        class="form-label"
                    >
                        Tanggal
                    </label>

                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        class="form-control"
                        value="{{ $tanggal }}"
                    >
                </div>

                <div class="col-md-4">
                    <label
                        for="lokasi"
                        class="form-label"
                    >
                        Validasi lokasi
                    </label>

                    <select
                        id="lokasi"
                        name="lokasi"
                        class="form-select"
                    >
                        <option value="">
                            Semua
                        </option>

                        <option
                            value="valid"
                            @selected(request('lokasi') === 'valid')
                        >
                            Lokasi valid
                        </option>

                        <option
                            value="tidak_valid"
                            @selected(request('lokasi') === 'tidak_valid')
                        >
                            Lokasi tidak valid/data lama
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Tampilkan
                    </button>

                    <a
                        href="{{ route('absensi.index') }}"
                        class="btn btn-light"
                    >
                        Hari Ini
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($absensi as $item)
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between gap-3 mb-3">
                            <div>
                                <h5 class="mb-1">
                                    {{ $item->petugas->nama }}
                                </h5>

                                <div class="text-muted small">
                                    {{ $item->waktu_absen
                                        ? $item->waktu_absen->format(
                                            'd-m-Y H:i:s'
                                        )
                                        : $item->tanggal->format('d-m-Y') }}
                                </div>
                            </div>

                            <div>
                                @if ($item->is_lokasi_valid)
                                    <span class="badge text-bg-success">
                                        Lokasi Valid
                                    </span>
                                @else
                                    <span class="badge text-bg-secondary">
                                        Data Lama
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($item->foto_absen_url)
                            <div
                                class="border rounded overflow-hidden mb-3"
                            >
                                <div
                                    class="text-center p-2"
                                    style="background: rgba(245, 245, 250, 0.96);"
                                >
                                    <div class="fw-semibold">
                                        {{ $item->latitude }},
                                        {{ $item->longitude }}
                                    </div>

                                    <div class="small">
                                        {{ $item->titikPantau?->nama_lokasi }}
                                        @if ($item->titikPantau?->kecamatan)
                                            ,
                                            {{ $item->titikPantau->kecamatan }}
                                        @endif
                                    </div>

                                    <div class="small">
                                        {{ $item->waktu_absen?->format(
                                            'd-m-Y H:i:s'
                                        ) }}
                                    </div>
                                </div>

                                <img
                                    src="{{ $item->foto_absen_url }}"
                                    alt="Foto absensi {{ $item->petugas->nama }}"
                                    class="img-fluid w-100"
                                    style="max-height: 430px; object-fit: cover;"
                                >
                            </div>
                        @endif

                        <dl class="row mb-0">
                            <dt class="col-sm-5">
                                Titik pantau
                            </dt>

                            <dd class="col-sm-7">
                                {{ $item->titikPantau?->nama_lokasi ?? '-' }}
                            </dd>

                            <dt class="col-sm-5">
                                Akurasi GPS
                            </dt>

                            <dd class="col-sm-7">
                                {{ $item->akurasi_gps !== null
                                    ? number_format($item->akurasi_gps, 0).' meter'
                                    : '-' }}
                            </dd>

                            <dt class="col-sm-5">
                                Jarak
                            </dt>

                            <dd class="col-sm-7">
                                {{ $item->jarak_meter !== null
                                    ? number_format($item->jarak_meter, 0).' meter'
                                    : '-' }}
                            </dd>

                            <dt class="col-sm-5">
                                Status
                            </dt>

                            <dd class="col-sm-7">
                                {{ $item->status_kehadiran }}
                                ·
                                {{ $item->status_ketersediaan }}
                            </dd>

                            <dt class="col-sm-5">
                                Lokasi peta
                            </dt>

                            <dd class="col-sm-7">
                                @if (
                                    $item->latitude !== null
                                    && $item->longitude !== null
                                )
                                    <a
                                        href="https://www.google.com/maps?q={{ $item->latitude }},{{ $item->longitude }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        Buka di Google Maps
                                    </a>
                                @else
                                    -
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center text-muted py-5">
                        Belum ada petugas yang melakukan absensi pada tanggal ini.
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Dashboard - CitaClean')

@section('content')
    <div class="mb-4">
        <h3 class="mb-1">
            Halo, {{ $user->nama }}
        </h3>

        <p class="text-muted mb-0">
            @if ($user->isPetugas())
                Ringkasan tugas dan absensi kamu hari ini.
            @elseif ($user->isAdmin())
                Ringkasan laporan dan kehadiran petugas hari ini.
            @else
                Ringkasan laporan pencemaran milik kamu.
            @endif
        </p>
    </div>

    <div class="row g-3">
        @foreach ($ringkasan as $status => $jumlah)
            <div class="col-6 col-md-4 col-xl">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="fs-2 fw-semibold">
                            {{ $jumlah }}
                        </div>

                        <x-status-badge :status="$status" />
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($user->isMasyarakat())
        <a
            href="{{ route('laporan.create') }}"
            class="btn btn-primary mt-4"
        >
            + Tambah Laporan
        </a>
    @endif

    @if ($user->isPetugas())
        <div class="card mt-4">
            <div class="card-body">
                <h5>
                    Absensi Hari Ini
                </h5>

                @if ($absensiPetugasHariIni)
                    <div class="alert alert-success mb-3">
                        Sudah absen pada
                        <strong>
                            {{ $absensiPetugasHariIni
                                ->waktu_absen?->format('H:i:s') }}
                        </strong>
                        di
                        <strong>
                            {{ $absensiPetugasHariIni
                                ->titikPantau?->nama_lokasi }}
                        </strong>.
                    </div>

                    <a
                        href="{{ route('absensi-saya.index') }}"
                        class="btn btn-outline-primary"
                    >
                        Lihat Bukti Absensi
                    </a>
                @else
                    <div class="alert alert-warning">
                        Kamu belum melakukan absensi hari ini.
                    </div>

                    <a
                        href="{{ route('absensi-saya.index') }}"
                        class="btn btn-primary"
                    >
                        Absen Sekarang
                    </a>
                @endif
            </div>
        </div>
    @endif

    @if ($user->isAdmin())
        <div class="card mt-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="mb-1">
                            Petugas yang Sudah Absen Hari Ini
                        </h5>

                        <div class="text-muted small">
                            {{ today()->format('d-m-Y') }}
                        </div>
                    </div>

                    <a
                        href="{{ route('absensi.index') }}"
                        class="btn btn-sm btn-outline-primary"
                    >
                        Lihat Semua
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Petugas</th>
                                <th>Waktu</th>
                                <th>Titik Pantau</th>
                                <th>Jarak</th>
                                <th>Lokasi</th>
                                <th>Ketersediaan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($absensiHariIni as $item)
                                <tr>
                                    <td>
                                        {{ $item->petugas->nama }}
                                    </td>

                                    <td>
                                        {{ $item->waktu_absen
                                            ? $item->waktu_absen
                                                ->format('H:i:s')
                                            : '-' }}
                                    </td>

                                    <td>
                                        {{ $item->titikPantau?->nama_lokasi
                                            ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->jarak_meter !== null
                                            ? number_format(
                                                $item->jarak_meter,
                                                0
                                            ).' m'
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

                                    <td>
                                        {{ $item->status_ketersediaan }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="6"
                                        class="text-center text-muted py-4"
                                    >
                                        Belum ada petugas yang absen hari ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection
@extends('layouts.app')

@section('title', $laporan->judul . ' - CitaClean')

@section('content')
    <div class="mb-3">
        <a
            href="{{ route('laporan.index') }}"
            class="btn btn-sm btn-outline-secondary"
        >
            ← Kembali
        </a>
    </div>

    <div class="card mb-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h3 class="mb-1">
                        {{ $laporan->judul }}
                    </h3>

                    <p class="text-muted">
                        Oleh {{ $laporan->user->nama }}
                        · {{ $laporan->titikPantau?->nama_lokasi ?? '-' }}

                        @if ($laporan->titikPantau?->kecamatan)
                            , {{ $laporan->titikPantau->kecamatan }}
                        @endif

                        · {{ $laporan->created_at->format('d-m-Y H:i') }}
                    </p>
                </div>

                <x-status-badge :status="$laporan->status" />
            </div>

            @if ($laporan->foto_url)
                <img
                    src="{{ $laporan->foto_url }}"
                    alt="{{ $laporan->judul }}"
                    class="img-fluid rounded mb-3"
                    style="max-height: 440px;"
                >
            @endif

            <div style="white-space: pre-line;">
                {{ $laporan->deskripsi }}
            </div>

            @if ($laporan->alasan_ditolak)
                <div class="alert alert-danger mt-3 mb-0">
                    <strong>Alasan ditolak:</strong>
                    {{ $laporan->alasan_ditolak }}
                </div>
            @endif

            @if (
                auth()->id() === $laporan->user_id
                && in_array($laporan->status, [
                    \App\Models\Laporan::STATUS_MENUNGGU,
                    \App\Models\Laporan::STATUS_DITOLAK,
                ], true)
            )
                <a
                    href="{{ route('laporan.edit', $laporan) }}"
                    class="btn btn-outline-primary mt-3"
                >
                    Edit atau Hapus
                </a>
            @endif
        </div>
    </div>

    @if (
        auth()->user()->isAdmin()
        && $laporan->status
            === \App\Models\Laporan::STATUS_MENUNGGU
    )
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="mb-3">
                    Verifikasi Laporan
                </h5>

                <form
                    method="POST"
                    action="{{ route(
                        'laporan.verifikasi',
                        $laporan
                    ) }}"
                >
                    @csrf
                    @method('PATCH')

                    <div class="row g-2">
                        <div class="col-md-8">
                            <input
                                type="text"
                                name="alasan_ditolak"
                                class="form-control"
                                value="{{ old('alasan_ditolak') }}"
                                placeholder="Alasan penolakan, wajib jika laporan ditolak"
                                maxlength="2000"
                            >
                        </div>

                        <div class="col-md-4">
                            <button
                                type="submit"
                                name="hasil"
                                value="Valid"
                                class="btn btn-success"
                            >
                                Valid
                            </button>

                            <button
                                type="submit"
                                name="hasil"
                                value="Ditolak"
                                class="btn btn-danger"
                                onclick="return confirm('Tolak laporan ini?')"
                            >
                                Tolak
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if (
        auth()->user()->isAdmin()
        && $laporan->status
            === \App\Models\Laporan::STATUS_VALID
        && !$laporan->penugasan
    )
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="mb-3">
                    Penugasan Petugas
                </h5>

                <form
                    method="POST"
                    action="{{ route(
                        'laporan.tugaskan',
                        $laporan
                    ) }}"
                    class="row g-2"
                >
                    @csrf

                    <div class="col-md-4">
                        <select
                            name="petugas_id"
                            class="form-select"
                            required
                            @disabled($petugasTersedia->isEmpty())
                        >
                            <option value="">
                                Pilih petugas tersedia hari ini
                            </option>

                            @foreach ($petugasTersedia as $petugas)
                                <option
                                    value="{{ $petugas->id }}"
                                    @selected(
                                        (int) old('petugas_id')
                                            === $petugas->id
                                    )
                                >
                                    {{ $petugas->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <input
                            type="text"
                            name="catatan_tugas"
                            class="form-control"
                            value="{{ old('catatan_tugas') }}"
                            placeholder="Detail penugasan untuk petugas"
                            maxlength="2000"
                            required
                            @disabled($petugasTersedia->isEmpty())
                        >
                    </div>

                    <div class="col-md-2">
                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                            @disabled($petugasTersedia->isEmpty())
                        >
                            Tugaskan
                        </button>
                    </div>
                </form>

                @if ($petugasTersedia->isEmpty())
                    <p class="text-danger small mt-2 mb-0">
                        Belum ada petugas tersedia hari ini.
                        Atur petugas melalui menu Absensi Petugas
                        dengan status Hadir dan Tersedia.
                    </p>
                @else
                    <p class="text-muted small mt-2 mb-0">
                        Tersedia {{ $petugasTersedia->count() }}
                        petugas yang hadir hari ini.
                    </p>
                @endif
            </div>
        </div>
    @endif

    @if ($laporan->penugasan)
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <h5>Informasi Penanganan</h5>

                    <x-status-badge :status="$laporan->status" />
                </div>

                <dl class="row mb-0">
                    <dt class="col-md-3">
                        Petugas
                    </dt>

                    <dd class="col-md-9">
                        {{ $laporan->penugasan->petugas->nama }}
                    </dd>

                    <dt class="col-md-3">
                        Catatan tugas
                    </dt>

                    <dd class="col-md-9">
                        {{ $laporan->penugasan->catatan_tugas }}
                    </dd>

                    <dt class="col-md-3">
                        Ditugaskan
                    </dt>

                    <dd class="col-md-9">
                        {{ $laporan->penugasan->tanggal_tugas
                            ? $laporan->penugasan->tanggal_tugas
                                ->format('d-m-Y H:i')
                            : $laporan->penugasan->created_at
                                ->format('d-m-Y H:i') }}
                    </dd>

                    @if ($laporan->penugasan->tanggal_mulai)
                        <dt class="col-md-3">
                            Mulai pengerjaan
                        </dt>

                        <dd class="col-md-9">
                            {{ $laporan->penugasan->tanggal_mulai
                                ->format('d-m-Y H:i') }}
                        </dd>
                    @endif

                    @if ($laporan->penugasan->tanggal_selesai)
                        <dt class="col-md-3">
                            Selesai
                        </dt>

                        <dd class="col-md-9">
                            {{ $laporan->penugasan->tanggal_selesai
                                ->format('d-m-Y H:i') }}
                        </dd>

                        <dt class="col-md-3">
                            Catatan penyelesaian
                        </dt>

                        <dd class="col-md-9">
                            {{ $laporan->penugasan->catatan_selesai }}
                        </dd>
                    @endif
                </dl>

                @if ($laporan->penugasan->foto_bukti_url)
                    <div class="mt-3">
                        <div class="fw-semibold mb-2">
                            Foto Bukti Penyelesaian
                        </div>

                        <img
                            src="{{ $laporan->penugasan->foto_bukti_url }}"
                            alt="Bukti penyelesaian"
                            class="img-fluid rounded"
                            style="max-height: 420px;"
                        >
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection
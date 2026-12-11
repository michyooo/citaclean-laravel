@extends('layouts.app')

@section('title', $laporan->judul . ' - Tugas CitaClean')

@section('content')
    <div class="mb-3">
        <a
            href="{{ route('tugas.index') }}"
            class="btn btn-sm btn-outline-secondary"
        >
            ← Kembali ke Tugas Saya
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h3 class="mb-1">
                        {{ $laporan->judul }}
                    </h3>

                    <p class="text-muted mb-0">
                        Laporan oleh {{ $laporan->user->nama }}
                    </p>
                </div>

                <x-status-badge :status="$laporan->status" />
            </div>

            <hr>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted small">
                        Lokasi
                    </div>

                    <div class="fw-semibold">
                        {{ $laporan->titikPantau?->nama_lokasi ?? '-' }}
                    </div>

                    @if ($laporan->titikPantau?->kecamatan)
                        <div>
                            Kecamatan
                            {{ $laporan->titikPantau->kecamatan }}
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">
                        Koordinat
                    </div>

                    @if ($laporan->titikPantau)
                        <a
                            href="https://www.google.com/maps?q={{ $laporan->titikPantau->latitude }},{{ $laporan->titikPantau->longitude }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            {{ $laporan->titikPantau->latitude }},
                            {{ $laporan->titikPantau->longitude }}
                        </a>
                    @else
                        -
                    @endif
                </div>
            </div>

            @if ($laporan->foto_url)
                <img
                    src="{{ $laporan->foto_url }}"
                    alt="{{ $laporan->judul }}"
                    class="img-fluid rounded my-4"
                    style="max-height: 420px;"
                >
            @endif

            <div class="mb-4">
                <div class="text-muted small mb-1">
                    Deskripsi laporan
                </div>

                <div style="white-space: pre-line;">
                    {{ $laporan->deskripsi }}
                </div>
            </div>

            <div class="alert alert-secondary mb-0">
                <div class="fw-semibold mb-1">
                    Catatan dari admin
                </div>

                {{ $penugasan->catatan_tugas }}
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <h4 class="mb-3">
                Proses Pengerjaan
            </h4>

            @if ($laporan->status === \App\Models\Laporan::STATUS_DIPROSES)
                @if (!$penugasan->tanggal_mulai)
                    <p class="text-muted">
                        Klik tombol berikut ketika pengerjaan di lokasi dimulai.
                    </p>

                    <form
                        method="POST"
                        action="{{ route(
                            'tugas.mulai',
                            $laporan
                        ) }}"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="btn btn-primary"
                            onclick="return confirm('Mulai pengerjaan tugas ini?')"
                        >
                            Mulai Pengerjaan
                        </button>
                    </form>
                @else
                    <div class="alert alert-success">
                        Pengerjaan dimulai pada
                        <strong>
                            {{ $penugasan->tanggal_mulai->format(
                                'd-m-Y H:i'
                            ) }}
                        </strong>.
                    </div>

                    <form
                        method="POST"
                        action="{{ route(
                            'tugas.selesai',
                            $laporan
                        ) }}"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label
                                for="bukti"
                                class="form-label"
                            >
                                Foto bukti penyelesaian
                            </label>

                            <input
                                type="file"
                                id="bukti"
                                name="bukti"
                                class="form-control @error('bukti') is-invalid @enderror"
                                accept=".jpg,.jpeg,.png,.webp,image/*"
                                required
                            >

                            <div class="form-text">
                                JPG, PNG, atau WebP. Maksimal 2 MB.
                            </div>

                            @error('bukti')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label
                                for="catatan_selesai"
                                class="form-label"
                            >
                                Catatan penyelesaian
                            </label>

                            <textarea
                                id="catatan_selesai"
                                name="catatan_selesai"
                                rows="5"
                                maxlength="2000"
                                class="form-control @error('catatan_selesai') is-invalid @enderror"
                                required
                            >{{ old('catatan_selesai') }}</textarea>

                            @error('catatan_selesai')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="btn btn-success"
                            onclick="return confirm('Selesaikan tugas dan kirim bukti?')"
                        >
                            Kirim Bukti dan Selesaikan
                        </button>
                    </form>
                @endif
            @elseif ($laporan->status === \App\Models\Laporan::STATUS_SELESAI)
                <div class="alert alert-success">
                    Tugas ini telah selesai.
                </div>

                <dl class="row mb-3">
                    <dt class="col-md-3">
                        Waktu selesai
                    </dt>

                    <dd class="col-md-9">
                        {{ $penugasan->tanggal_selesai
                            ? $penugasan->tanggal_selesai->format(
                                'd-m-Y H:i'
                            )
                            : '-' }}
                    </dd>

                    <dt class="col-md-3">
                        Catatan
                    </dt>

                    <dd class="col-md-9">
                        {{ $penugasan->catatan_selesai ?: '-' }}
                    </dd>
                </dl>

                @if ($penugasan->foto_bukti_url)
                    <img
                        src="{{ $penugasan->foto_bukti_url }}"
                        alt="Bukti penyelesaian"
                        class="img-fluid rounded"
                        style="max-height: 420px;"
                    >
                @endif
            @else
                <div class="alert alert-warning mb-0">
                    Tugas belum dapat dikerjakan karena status laporan
                    adalah {{ $laporan->status }}.
                </div>
            @endif
        </div>
    </div>
@endsection
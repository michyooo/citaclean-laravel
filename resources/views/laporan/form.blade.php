@extends('layouts.app')

@section(
    'title',
    ($laporan ? 'Edit' : 'Tambah') . ' Laporan - CitaClean'
)

@section('content')
    <div
        class="card mx-auto"
        style="max-width: 760px;"
    >
        <div class="card-body p-4">
            <h3 class="mb-1">
                {{ $laporan ? 'Edit' : 'Tambah' }} Laporan
            </h3>

            <p class="text-muted">
                Unggah foto kondisi pencemaran dengan ukuran maksimal 2 MB.
            </p>

            @if ($titikPantau->isEmpty())
                <div class="alert alert-warning">
                    Belum ada titik pantau. Hubungi admin untuk menambahkan lokasi.
                </div>
            @endif

            <form
                method="POST"
                action="{{ $laporan
                    ? route('laporan.update', $laporan)
                    : route('laporan.store') }}"
                enctype="multipart/form-data"
            >
                @csrf

                @if ($laporan)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label
                        for="judul"
                        class="form-label"
                    >
                        Judul laporan
                    </label>

                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        class="form-control"
                        value="{{ old('judul', $laporan?->judul) }}"
                        maxlength="200"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label
                        for="titik_pantau_id"
                        class="form-label"
                    >
                        Titik pantau
                    </label>

                    <select
                        id="titik_pantau_id"
                        name="titik_pantau_id"
                        class="form-select"
                        required
                    >
                        <option value="">
                            Pilih lokasi
                        </option>

                        @foreach ($titikPantau as $titik)
                            <option
                                value="{{ $titik->id }}"
                                @selected(
                                    (int) old(
                                        'titik_pantau_id',
                                        $laporan?->titik_pantau_id
                                    ) === $titik->id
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
                        for="deskripsi"
                        class="form-label"
                    >
                        Deskripsi
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="5"
                        class="form-control"
                        required
                    >{{ old('deskripsi', $laporan?->deskripsi) }}</textarea>
                </div>

                @if ($laporan?->foto_url)
                    <div class="mb-3">
                        <div class="form-label">
                            Foto saat ini
                        </div>

                        <img
                            src="{{ $laporan->foto_url }}"
                            alt="{{ $laporan->judul }}"
                            class="img-fluid rounded"
                            style="max-height: 300px;"
                        >
                    </div>
                @endif

                <div class="mb-3">
                    <label
                        for="foto"
                        class="form-label"
                    >
                        Foto bukti
                    </label>

                    <input
                        type="file"
                        id="foto"
                        name="foto"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp,image/*"
                        {{ $laporan ? '' : 'required' }}
                    >

                    <div class="form-text">
                        JPG, PNG, atau WebP. Maksimal 2 MB.
                        @if ($laporan)
                            Kosongkan jika foto tidak diubah.
                        @endif
                    </div>
                </div>

                <div class="d-flex justify-content-between gap-2">
                    <div>
                        <button
                            type="submit"
                            class="btn btn-primary"
                            @disabled($titikPantau->isEmpty())
                        >
                            Simpan
                        </button>

                        <a
                            href="{{ route('laporan.index') }}"
                            class="btn btn-light"
                        >
                            Batal
                        </a>
                    </div>
                </div>
            </form>

            @if ($laporan)
                <hr>

                <form
                    method="POST"
                    action="{{ route(
                        'laporan.destroy',
                        $laporan
                    ) }}"
                    onsubmit="return confirm('Hapus laporan ini?')"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-outline-danger"
                    >
                        Hapus Laporan
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
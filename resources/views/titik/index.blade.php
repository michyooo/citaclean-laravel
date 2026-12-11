@extends('layouts.app')

@section('title', 'Titik Pantau - CitaClean')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">Titik Pantau Sungai Citarum</h3>

            <p class="text-muted mb-0">
                Daftar lokasi pemantauan yang digunakan pada laporan.
            </p>
        </div>

        @if ($titikEdit)
            <a
                href="{{ route('titik.index') }}"
                class="btn btn-outline-secondary"
            >
                Batal Edit
            </a>
        @endif
    </div>

    @if (auth()->user()->isAdmin())
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3">
                    {{ $titikEdit ? 'Edit Titik Pantau' : 'Tambah Titik Pantau' }}
                </h5>

                <form
                    method="POST"
                    action="{{ $titikEdit
                        ? route('titik.update', $titikEdit)
                        : route('titik.store') }}"
                    class="row g-3"
                >
                    @csrf

                    @if ($titikEdit)
                        @method('PUT')
                    @endif

                    <div class="col-md-4">
                        <label for="nama_lokasi" class="form-label">
                            Nama lokasi
                        </label>

                        <input
                            type="text"
                            id="nama_lokasi"
                            name="nama_lokasi"
                            class="form-control"
                            value="{{ old('nama_lokasi', $titikEdit?->nama_lokasi) }}"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="col-md-4">
                        <label for="kecamatan" class="form-label">
                            Kecamatan
                        </label>

                        <input
                            type="text"
                            id="kecamatan"
                            name="kecamatan"
                            class="form-control"
                            value="{{ old('kecamatan', $titikEdit?->kecamatan) }}"
                            maxlength="100"
                        >
                    </div>

                    <div class="col-md-2">
                        <label for="latitude" class="form-label">
                            Latitude
                        </label>

                        <input
                            type="number"
                            id="latitude"
                            name="latitude"
                            class="form-control"
                            value="{{ old('latitude', $titikEdit?->latitude) }}"
                            min="-90"
                            max="90"
                            step="0.0000001"
                            required
                        >
                    </div>

                    <div class="col-md-2">
                        <label for="longitude" class="form-label">
                            Longitude
                        </label>

                        <input
                            type="number"
                            id="longitude"
                            name="longitude"
                            class="form-control"
                            value="{{ old('longitude', $titikEdit?->longitude) }}"
                            min="-180"
                            max="180"
                            step="0.0000001"
                            required
                        >
                    </div>

                    <div class="col-md-10">
                        <label for="deskripsi" class="form-label">
                            Deskripsi
                        </label>

                        <input
                            type="text"
                            id="deskripsi"
                            name="deskripsi"
                            class="form-control"
                            value="{{ old('deskripsi', $titikEdit?->deskripsi) }}"
                        >
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            {{ $titikEdit ? 'Simpan' : 'Tambah' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Lokasi</th>
                        <th>Kecamatan</th>
                        <th>Koordinat</th>
                        <th>Deskripsi</th>

                        @if (auth()->user()->isAdmin())
                            <th width="180">Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse ($titikPantau as $item)
                        <tr>
                            <td>{{ $item->nama_lokasi }}</td>
                            <td>{{ $item->kecamatan ?: '-' }}</td>

                            <td>
                                <a
                                    href="https://www.google.com/maps?q={{ $item->latitude }},{{ $item->longitude }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    {{ $item->latitude }}, {{ $item->longitude }}
                                </a>
                            </td>

                            <td>{{ $item->deskripsi ?: '-' }}</td>

                            @if (auth()->user()->isAdmin())
                                <td class="text-nowrap">
                                    <a
                                        href="{{ route('titik.index', ['edit' => $item->id]) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('titik.destroy', $item) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('Hapus titik pantau ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}"
                                class="text-center text-muted py-4"
                            >
                                Belum ada titik pantau.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
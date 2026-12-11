@extends('layouts.app')

@section('title', 'Edukasi - CitaClean')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">Materi Edukasi</h3>

            <p class="text-muted mb-0">
                Informasi tentang kebersihan dan pencemaran Sungai Citarum.
            </p>
        </div>

        @if ($materiEdit)
            <a
                href="{{ route('edukasi.index') }}"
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
                    {{ $materiEdit
                        ? 'Edit Materi'
                        : 'Tambah Materi' }}
                </h5>

                <form
                    method="POST"
                    action="{{ $materiEdit
                        ? route('edukasi.update', $materiEdit)
                        : route('edukasi.store') }}"
                    enctype="multipart/form-data"
                >
                    @csrf

                    @if ($materiEdit)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label
                            for="judul"
                            class="form-label"
                        >
                            Judul
                        </label>

                        <input
                            type="text"
                            id="judul"
                            name="judul"
                            class="form-control"
                            value="{{ old(
                                'judul',
                                $materiEdit?->judul
                            ) }}"
                            maxlength="200"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label
                            for="konten"
                            class="form-label"
                        >
                            Konten
                        </label>

                        <textarea
                            id="konten"
                            name="konten"
                            rows="5"
                            class="form-control"
                            required
                        >{{ old('konten', $materiEdit?->konten) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label
                            for="gambar"
                            class="form-label"
                        >
                            Gambar
                        </label>

                        <input
                            type="file"
                            id="gambar"
                            name="gambar"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp,image/*"
                        >

                        <div class="form-text">
                            JPG, PNG, atau WebP. Maksimal 2 MB.
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        {{ $materiEdit
                            ? 'Simpan Perubahan'
                            : 'Tambah Materi' }}
                    </button>
                </form>
            </div>
        </div>
    @endif

    <div class="row g-3">
        @forelse ($materi as $item)
            <div class="col-md-6">
                <div class="card h-100">
                    @if ($item->gambar_url)
                        <img
                            src="{{ $item->gambar_url }}"
                            alt="{{ $item->judul }}"
                            class="card-img-top"
                            style="height: 220px; object-fit: cover;"
                        >
                    @endif

                    <div class="card-body">
                        <h5>{{ $item->judul }}</h5>

                        <p class="text-muted small">
                            Ditulis oleh {{ $item->admin->nama }}
                            · {{ $item->created_at->format('d-m-Y') }}
                        </p>

                        <p>
                            {{ \Illuminate\Support\Str::limit(
                                $item->konten,
                                160
                            ) }}
                        </p>

                        <a
                            href="{{ route('edukasi.show', $item) }}"
                            class="btn btn-sm btn-primary"
                        >
                            Baca
                        </a>

                        @if (auth()->user()->isAdmin())
                            <a
                                href="{{ route(
                                    'edukasi.index',
                                    ['edit' => $item->id]
                                ) }}"
                                class="btn btn-sm btn-outline-primary"
                            >
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route(
                                    'edukasi.destroy',
                                    $item
                                ) }}"
                                class="d-inline"
                                onsubmit="return confirm('Hapus materi ini?')"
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
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center text-muted">
                        Belum ada materi edukasi.
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
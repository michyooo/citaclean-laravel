@extends('layouts.app')

@section('title', $edukasi->judul . ' - CitaClean')

@section('content')
    <a
        href="{{ route('edukasi.index') }}"
        class="btn btn-sm btn-outline-secondary mb-3"
    >
        ← Kembali
    </a>

    <article class="card">
        <div class="card-body p-4">
            <h2>{{ $edukasi->judul }}</h2>

            <p class="text-muted">
                Oleh {{ $edukasi->admin->nama }}
                · {{ $edukasi->created_at->format('d-m-Y H:i') }}
            </p>

            @if ($edukasi->gambar_url)
                <img
                    src="{{ $edukasi->gambar_url }}"
                    alt="{{ $edukasi->judul }}"
                    class="img-fluid rounded mb-4"
                    style="max-height: 480px;"
                >
            @endif

            <div style="white-space: pre-line;">
                {{ $edukasi->konten }}
            </div>
        </div>
    </article>
@endsection
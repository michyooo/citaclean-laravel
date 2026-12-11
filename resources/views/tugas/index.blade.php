@extends('layouts.app')

@section('title', 'Tugas Saya - CitaClean')

@section('content')
    <div class="mb-4">
        <h3 class="mb-1">
            Tugas Saya
        </h3>

        <p class="text-muted mb-0">
            Daftar laporan yang ditugaskan kepada kamu.
        </p>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Laporan</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Ditugaskan</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tugas as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">
                                    {{ $item->laporan->judul }}
                                </div>

                                @if ($item->tanggal_mulai)
                                    <small class="text-muted">
                                        Mulai:
                                        {{ $item->tanggal_mulai->format(
                                            'd-m-Y H:i'
                                        ) }}
                                    </small>
                                @endif
                            </td>

                            <td>
                                {{ $item->laporan->titikPantau?->nama_lokasi
                                    ?? '-' }}

                                @if ($item->laporan->titikPantau?->kecamatan)
                                    <br>

                                    <small class="text-muted">
                                        {{ $item->laporan->titikPantau->kecamatan }}
                                    </small>
                                @endif
                            </td>

                            <td>
                                <x-status-badge
                                    :status="$item->laporan->status"
                                />
                            </td>

                            <td>
                                {{ $item->tanggal_tugas
                                    ? $item->tanggal_tugas->format('d-m-Y H:i')
                                    : $item->created_at->format('d-m-Y H:i') }}
                            </td>

                            <td>
                                <a
                                    href="{{ route(
                                        'tugas.show',
                                        $item->laporan
                                    ) }}"
                                    class="btn btn-sm btn-primary"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="5"
                                class="text-center text-muted py-5"
                            >
                                Belum ada tugas yang diberikan kepada kamu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
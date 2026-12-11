@extends('layouts.app')

@section('title', 'Laporan - CitaClean')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="mb-1">Laporan Pencemaran</h3>

            <p class="text-muted mb-0">
                Daftar laporan pencemaran Sungai Citarum.
            </p>
        </div>

        @if ($user->isMasyarakat())
            <div class="d-flex gap-2">
                <a
                    href="{{ route('laporan.index') }}"
                    class="btn btn-sm {{
                        request()->boolean('milik_saya')
                            ? 'btn-outline-secondary'
                            : 'btn-secondary'
                    }}"
                >
                    Publik
                </a>

                <a
                    href="{{ route(
                        'laporan.index',
                        ['milik_saya' => 1]
                    ) }}"
                    class="btn btn-sm {{
                        request()->boolean('milik_saya')
                            ? 'btn-secondary'
                            : 'btn-outline-secondary'
                    }}"
                >
                    Milik Saya
                </a>

                <a
                    href="{{ route('laporan.create') }}"
                    class="btn btn-sm btn-primary"
                >
                    + Tambah
                </a>
            </div>
        @elseif ($user->isAdmin())
            <form
                method="GET"
                action="{{ route('laporan.index') }}"
            >
                <select
                    name="status"
                    class="form-select form-select-sm"
                    onchange="this.form.submit()"
                >
                    <option value="">
                        Semua status
                    </option>

                    @foreach (\App\Models\Laporan::DAFTAR_STATUS as $status)
                        <option
                            value="{{ $status }}"
                            @selected(request('status') === $status)
                        >
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Lokasi</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($laporan as $item)
                        <tr>
                            <td>
                                <a
                                    href="{{ route(
                                        'laporan.show',
                                        $item
                                    ) }}"
                                    class="text-decoration-none fw-semibold"
                                >
                                    {{ $item->judul }}
                                </a>
                            </td>

                            <td>
                                {{ $item->titikPantau?->nama_lokasi ?? '-' }}
                            </td>

                            <td>{{ $item->user->nama }}</td>

                            <td>
                                <x-status-badge :status="$item->status" />
                            </td>

                            <td>
                                {{ $item->created_at->format('d-m-Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="5"
                                class="text-center text-muted py-4"
                            >
                                Belum ada laporan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
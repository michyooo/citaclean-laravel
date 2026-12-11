@extends('layouts.app')

@section('title', 'Manajemen Akun - CitaClean')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">
                Manajemen Akun
            </h3>

            <p class="text-muted mb-0">
                Kelola akun masyarakat, petugas, dan admin.
            </p>
        </div>

        @if ($akunEdit)
            <a
                href="{{ route('akun.index') }}"
                class="btn btn-outline-secondary"
            >
                Batal Edit
            </a>
        @endif
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="mb-3">
                {{ $akunEdit ? 'Edit Akun' : 'Tambah Akun' }}
            </h5>

            <form
                method="POST"
                action="{{ $akunEdit
                    ? route('akun.update', $akunEdit)
                    : route('akun.store') }}"
                class="row g-3"
            >
                @csrf

                @if ($akunEdit)
                    @method('PUT')
                @endif

                <div class="col-md-4">
                    <label class="form-label" for="nama">
                        Nama
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        class="form-control"
                        value="{{ old('nama', $akunEdit?->nama) }}"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $akunEdit?->email) }}"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="no_hp">
                        Nomor HP
                    </label>

                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        class="form-control"
                        value="{{ old('no_hp', $akunEdit?->no_hp) }}"
                        maxlength="20"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="role">
                        Role
                    </label>

                    <select
                        id="role"
                        name="role"
                        class="form-select"
                        required
                    >
                        @foreach (
                            ['masyarakat', 'petugas', 'admin']
                            as $role
                        )
                            <option
                                value="{{ $role }}"
                                @selected(
                                    old(
                                        'role',
                                        $akunEdit?->role
                                            ?? 'masyarakat'
                                    ) === $role
                                )
                            >
                                {{ ucfirst($role) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="password">
                        {{ $akunEdit
                            ? 'Kata Sandi Baru'
                            : 'Kata Sandi' }}
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        minlength="6"
                        {{ $akunEdit ? '' : 'required' }}
                    >

                    @if ($akunEdit)
                        <div class="form-text">
                            Kosongkan jika kata sandi tidak diubah.
                        </div>
                    @endif
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        {{ $akunEdit
                            ? 'Simpan Perubahan'
                            : 'Tambah Akun' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Nomor HP</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                {{ $user->nama }}

                                @if (auth()->id() === $user->id)
                                    <span class="badge text-bg-secondary">
                                        Akun Saya
                                    </span>
                                @endif
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="badge text-bg-info">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td>{{ $user->no_hp ?: '-' }}</td>

                            <td class="text-nowrap">
                                <a
                                    href="{{ route(
                                        'akun.index',
                                        ['edit' => $user->id]
                                    ) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Edit
                                </a>

                                @if (auth()->id() !== $user->id)
                                    <form
                                        method="POST"
                                        action="{{ route(
                                            'akun.destroy',
                                            $user
                                        ) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('Hapus akun ini?')"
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
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="5"
                                class="text-center text-muted py-4"
                            >
                                Belum ada akun.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
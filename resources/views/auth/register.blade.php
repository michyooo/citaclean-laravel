@extends('layouts.app')

@section('title', 'Daftar - CitaClean')

@section('content')
    <div
        class="card mx-auto"
        style="max-width: 500px;"
    >
        <div class="card-body p-4">
            <h4 class="mb-1">
                Daftar Akun CitaClean
            </h4>

            <p class="text-muted">
                Akun yang didaftarkan akan memiliki role masyarakat.
            </p>

            <form
                method="POST"
                action="{{ route('register.process') }}"
            >
                @csrf

                <div class="mb-3">
                    <label
                        for="nama"
                        class="form-label"
                    >
                        Nama
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        class="form-control @error('nama') is-invalid @enderror"
                        value="{{ old('nama') }}"
                        maxlength="100"
                        required
                        autofocus
                    >

                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label
                        for="email"
                        class="form-label"
                    >
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        maxlength="150"
                        required
                    >

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label
                        for="no_hp"
                        class="form-label"
                    >
                        Nomor HP
                    </label>

                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        class="form-control @error('no_hp') is-invalid @enderror"
                        value="{{ old('no_hp') }}"
                        maxlength="20"
                    >

                    @error('no_hp')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label
                        for="password"
                        class="form-label"
                    >
                        Kata sandi
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        minlength="6"
                        required
                    >

                    <div class="form-text">
                        Minimal 6 karakter.
                    </div>

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label
                        for="password_confirmation"
                        class="form-label"
                    >
                        Konfirmasi kata sandi
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        minlength="6"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="btn btn-primary w-100"
                >
                    Daftar
                </button>
            </form>

            <p class="mt-3 mb-0 small">
                Sudah punya akun?

                <a href="{{ route('login') }}">
                    Masuk
                </a>
            </p>
        </div>
    </div>
@endsection
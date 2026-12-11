@extends('layouts.app')

@section('title', 'Masuk - CitaClean')

@section('content')
    <div
        class="card mx-auto"
        style="max-width: 430px;"
    >
        <div class="card-body p-4">
            <h4 class="mb-1">
                Masuk ke CitaClean
            </h4>

            <p class="text-muted">
                Laporkan dan pantau pencemaran Sungai Citarum.
            </p>

            <form
                method="POST"
                action="{{ route('login.process') }}"
            >
                @csrf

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
                        autocomplete="email"
                        required
                        autofocus
                    >

                    @error('email')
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
                        autocomplete="current-password"
                        required
                    >

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        class="form-check-input"
                        value="1"
                    >

                    <label
                        for="remember"
                        class="form-check-label"
                    >
                        Ingat saya
                    </label>
                </div>

                <button
                    type="submit"
                    class="btn btn-primary w-100"
                >
                    Masuk
                </button>
            </form>

            <p class="mt-3 mb-0 small">
                Belum punya akun?

                <a href="{{ route('register') }}">
                    Daftar sebagai masyarakat
                </a>
            </p>
        </div>
    </div>
@endsection
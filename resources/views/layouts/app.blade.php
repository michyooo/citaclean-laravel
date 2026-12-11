<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>@yield('title', 'CitaClean')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            min-height: 100vh;
            background: #f0f7f4;
        }

        .navbar-citaclean {
            background: linear-gradient(90deg, #065f46, #0369a1);
        }

        .card {
            border: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
        }

        .btn-primary {
            --bs-btn-bg: #0f766e;
            --bs-btn-border-color: #0f766e;
            --bs-btn-hover-bg: #115e59;
            --bs-btn-hover-border-color: #115e59;
        }

        .stat-card {
            transition: transform 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }
    </style>

    @stack('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-citaclean mb-4">
        <div class="container">
            <a
                class="navbar-brand fw-semibold"
                href="{{ auth()->check()
                    ? route('dashboard')
                    : route('login') }}"
            >
                🌿 CitaClean
            </a>

            @auth
                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarCitaClean"
                    aria-controls="navbarCitaClean"
                    aria-expanded="false"
                    aria-label="Buka navigasi"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div
                    class="collapse navbar-collapse"
                    id="navbarCitaClean"
                >
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a
                                class="nav-link {{
                                    request()->routeIs('dashboard')
                                        ? 'active'
                                        : ''
                                }}"
                                href="{{ route('dashboard') }}"
                            >
                                Dashboard
                            </a>
                        </li>

                       @if (auth()->user()->isPetugas())
    <li class="nav-item">
        <a
            class="nav-link {{
                request()->routeIs('absensi-saya.*')
                    ? 'active'
                    : ''
            }}"
            href="{{ route('absensi-saya.index') }}"
        >
            Absensi Saya
        </a>
    </li>

    <li class="nav-item">
        <a
            class="nav-link {{
                request()->routeIs('tugas.*')
                    ? 'active'
                    : ''
            }}"
            href="{{ route('tugas.index') }}"
        >
            Tugas Saya
        </a>
    </li>
@else
    <li class="nav-item">
        <a
            class="nav-link {{
                request()->routeIs('laporan.*')
                    ? 'active'
                    : ''
            }}"
            href="{{ route('laporan.index') }}"
        >
            Laporan
        </a>
    </li>
@endif

                        @if (auth()->user()->isAdmin())
    <li class="nav-item">
        <a
            class="nav-link {{
                request()->routeIs('akun.*')
                    ? 'active'
                    : ''
            }}"
            href="{{ route('akun.index') }}"
        >
            Akun
        </a>
    </li>

    <li class="nav-item">
        <a
            class="nav-link {{
                request()->routeIs('absensi.*')
                    ? 'active'
                    : ''
            }}"
            href="{{ route('absensi.index') }}"
        >
            Absensi Petugas
        </a>
    </li>
@endif

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('titik.*') ? 'active' : '' }}"
                                href="{{ route('titik.index') }}"
                            >
                                Titik Pantau
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('edukasi.*') ? 'active' : '' }}"
                                href="{{ route('edukasi.index') }}"
                            >
                                Edukasi
                            </a>
                        </li>
                    </ul>

                    <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                        <span class="text-white small">
                            {{ auth()->user()->nama }}
                            ({{ ucfirst(auth()->user()->role) }})
                        </span>

                        <form
                            method="POST"
                            action="{{ route('logout') }}"
                            class="m-0"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="btn btn-sm btn-light"
                            >
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('success'))
            <div
                class="alert alert-success alert-dismissible fade show"
                role="alert"
            >
                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup"
                ></button>
            </div>
        @endif

        @if (session('error'))
            <div
                class="alert alert-danger alert-dismissible fade show"
                role="alert"
            >
                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup"
                ></button>
            </div>
        @endif

        @if ($errors->any())
            <div
                class="alert alert-danger"
                role="alert"
            >
                <div class="fw-semibold mb-1">
                    Data belum benar:
                </div>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    ></script>

    @stack('scripts')
</body>
</html>
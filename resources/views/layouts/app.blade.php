<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - InventarisApp</title>
    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --app-accent: #0d6efd;
            --app-bg: #f8f9fa;
        }
        body {
            background-color: var(--app-bg);
            color: #212529;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .navbar-brand {
            letter-spacing: -0.2px;
        }
        .card {
            border: 1px solid rgba(0,0,0,.08);
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
        }
        .table th {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
        }
        .font-monospace {
            font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace !important;
        }
    </style>
</head>
<body>

<!-- Navbar Operasional -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary-subtle sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <i class="bi bi-box-seam-fill text-primary"></i>
            <span>Inventaris<span class="text-primary">App</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="appNavbar">
            @auth
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi me-1"></i> Dashboard
                        </a>
                    </li>

                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}" href="{{ route('items.index') }}">Data Barang</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.requests') ? 'active' : '' }}" href="{{ route('admin.requests') }}">Persetujuan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Pengguna</a>
                        </li>
                    @elseif(auth()->user()->role === 'petugas')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('petugas.handoverForm') ? 'active' : '' }}" href="{{ route('petugas.handoverForm') }}">Serah-Terima</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('petugas.returnForm') ? 'active' : '' }}" href="{{ route('petugas.returnForm') }}">Pengembalian</a>
                        </li>
                    @elseif(auth()->user()->role === 'peminjam')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('borrow.create') ? 'active' : '' }}" href="{{ route('borrow.create') }}">Ajukan Pinjaman</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('borrow.myrequests') ? 'active' : '' }}" href="{{ route('borrow.myrequests') }}">Riwayat Pinjaman</a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end text-light lh-sm">
                        <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                        <span class="badge text-bg-secondary text-uppercase" style="font-size: 0.65rem;">{{ auth()->user()->role }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm" title="Keluar">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>

<!-- Main Container -->
<main class="container-fluid px-4 py-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
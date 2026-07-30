<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Inventaris')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1a237e, #0d47a1);
            width: 250px;
            position: fixed;
            top: 0; left: 0;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 10px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
        }
        .sidebar .nav-link i { width: 20px; }
        .main-content { margin-left: 250px; }
        .topbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .btn-primary { background: #1a237e; border-color: #1a237e; }
        .btn-primary:hover { background: #0d47a1; border-color: #0d47a1; }
        .badge-masuk { background-color: #e8f5e9; color: #2e7d32; }
        .badge-keluar { background-color: #ffebee; color: #c62828; }
    </style>
</head>
<body>

    {{-- Sidebar --}}
    <div class="sidebar p-3">
        <div class="text-white text-center mb-4 py-3">
            <i class="bi bi-box-seam fs-2"></i>
            <h6 class="mt-2 fw-bold">Sistem Inventaris</h6>
        </div>

        <nav class="nav flex-column">
            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}"
               href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <hr class="text-white opacity-25">
            <small class="text-white opacity-50 px-3 mb-1">MASTER DATA</small>
            <a class="nav-link {{ request()->is('kategori*') ? 'active' : '' }}"
               href="{{ route('kategori.index') }}">
                <i class="bi bi-tags me-2"></i> Kategori
            </a>
            <a class="nav-link {{ request()->is('supplier*') ? 'active' : '' }}"
               href="{{ route('supplier.index') }}">
                <i class="bi bi-truck me-2"></i> Supplier
            </a>
            <a class="nav-link {{ request()->is('barang*') ? 'active' : '' }}"
               href="{{ route('barang.index') }}">
                <i class="bi bi-box me-2"></i> Barang
            </a>
            <hr class="text-white opacity-25">
            <small class="text-white opacity-50 px-3 mb-1">TRANSAKSI</small>
            <a class="nav-link {{ request()->is('transaksi*') ? 'active' : '' }}"
               href="{{ route('transaksi.index') }}">
                <i class="bi bi-arrow-left-right me-2"></i> Transaksi
            </a>
            <a class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}"
               href="{{ route('laporan.index') }}">
                <i class="bi bi-file-earmark-text me-2"></i> Laporan
            </a>
        </nav>

        <div class="position-absolute bottom-0 start-0 w-100 p-3">
            <div class="text-white opacity-75 small text-center mb-2">
                {{ Auth::user()->name }}
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm w-100" type="submit">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="main-content">

        {{-- Topbar --}}
        <div class="topbar px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary">@yield('title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle text-primary fs-5"></i>
                <span class="text-muted small">{{ Auth::user()->name }}</span>
            </div>
        </div>

        {{-- Pesan Sukses --}}
        <div class="px-4 pt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        {{-- Content --}}
        <div class="p-4">
            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
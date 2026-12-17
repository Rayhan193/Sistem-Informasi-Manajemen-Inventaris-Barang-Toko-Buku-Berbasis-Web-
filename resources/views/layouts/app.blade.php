<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIM-Inventaris Toko Buku') - Usaha Jaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy-primary: #1b365d;
            --navy-dark: #122643;
            --sidebar-width: 250px;
        }
        body {
            background-color: #f3f6fa;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            min-height: 100vh;
        }
        .topbar {
            background-color: var(--navy-primary);
            color: #ffffff;
            height: 58px;
            z-index: 1030;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
        }
        .sidebar {
            width: var(--sidebar-width);
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
            min-height: calc(100vh - 58px);
        }
        .sidebar .nav-link {
            color: #334155;
            font-weight: 500;
            padding: 0.65rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.15s ease;
        }
        .sidebar .nav-link:hover {
            background-color: #eef2ff;
            color: var(--navy-primary);
        }
        .sidebar .nav-link.active {
            background-color: var(--navy-primary);
            color: #ffffff;
        }
        .sidebar-heading {
            font-size: 0.72rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #94a3b8;
            font-weight: 700;
            padding: 0.75rem 1rem 0.35rem;
        }
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 1.5rem;
        }
        .kpi-card {
            border: 0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.07);
            transition: transform 0.15s ease;
        }
        .kpi-card:hover {
            transform: translateY(-2px);
        }
        .kpi-icon {
            width: 46px;
            height: 46px;
            border-radius: 0.65rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }
        .card-panel {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        }
        .table th {
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #475569;
            background-color: #f8fafc;
            white-space: nowrap;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Top Navigation Bar --}}
    <header class="topbar navbar navbar-dark sticky-top px-3">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-light btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <a href="{{ route('dashboard') }}" class="navbar-brand mb-0 h1 fs-6 fw-bold text-white text-decoration-none d-flex align-items-center gap-2">
                <i class="bi bi-book-half text-warning"></i>
                <span>SIM-INVENTARIS TOKO BUKU</span>
                <span class="d-none d-md-inline fw-normal text-white-50">| Toko Buku Usaha Jaya</span>
            </a>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none sm-block d-sm-block">
                <div class="small fw-semibold text-white">
                    {{ auth()->user()->nama_lengkap }}
                    <span class="badge {{ auth()->user()->isAdmin() ? 'bg-warning text-dark' : 'bg-info text-dark' }} ms-1">
                        {{ auth()->user()->isAdmin() ? 'Admin' : 'Staff' }}
                    </span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>Keluar
                </button>
            </form>
        </div>
    </header>

    <div class="d-flex">
        {{-- Persistent Left Sidebar (Desktop) --}}
        <aside class="sidebar p-3 d-none d-lg-block">
            @include('layouts.partials.sidebar-nav')
        </aside>

        {{-- Offcanvas Sidebar (Mobile) --}}
        <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header text-white" style="background-color: var(--navy-primary);">
                <h6 class="offcanvas-title fw-bold" id="mobileSidebarLabel">
                    <i class="bi bi-book-half text-warning me-2"></i>Pustaka Borneo
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body p-3">
                @include('layouts.partials.sidebar-nav')
            </div>
        </div>

        {{-- Main Content Area --}}
        <main class="main-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('warning') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-x-octagon-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i>Terdapat kesalahan input:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

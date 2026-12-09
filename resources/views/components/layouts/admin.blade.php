@props(['title' => 'Dashboard'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .sidebar { width: 250px; min-height: 100vh; background: #1e293b; }
        body { background: #f1f5f9; }
    </style>
</head>
<body>
    <div class="d-flex">
        {{-- Sidebar desktop --}}
        <aside class="sidebar d-none d-lg-flex flex-column p-3 text-white">
            <a href="{{ route('admin.dashboard') }}" class="fs-5 fw-bold text-white text-decoration-none mb-4">
                <i class="bi bi-mortarboard-fill me-2"></i>{{ config('app.name') }}
            </a>
            <x-admin-menu />
        </aside>

        {{-- Sidebar mobile --}}
        <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="menuMobile">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">{{ config('app.name') }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <x-admin-menu />
            </div>
        </div>

        <div class="flex-grow-1 min-vw-0">
            <nav class="navbar bg-white border-bottom px-3">
                <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#menuMobile">
                    <i class="bi bi-list"></i>
                </button>
                <span class="fw-semibold ms-2 me-auto">{{ $title }}</span>
                <span class="text-muted small me-3 d-none d-sm-inline">{{ auth()->user()->name }}</span>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-box-arrow-right me-1"></i>Keluar
                    </button>
                </form>
            </nav>

            <main class="p-3 p-md-4">
                <x-alert />
                {{ $slot }}
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
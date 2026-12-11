<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | PT. Young Il Indonesia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <div class="admin-wrapper d-flex min-vh-100">
        <aside class="admin-sidebar offcanvas-lg offcanvas-start text-white" tabindex="-1" id="adminSidebar">
            <div class="offcanvas-header d-lg-none border-bottom border-secondary">
                <span class="fw-bold">Menu Administrator</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup"></button>
            </div>

            <div class="p-4 border-bottom border-white border-opacity-10">
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-white d-block">
                    <span class="eyebrow d-block">ADMIN PANEL</span>
                    <span class="fs-5 fw-bold">Pabrik Kulit</span>
                </a>
                <small class="text-white-50 d-block mt-1">PT. Young Il Indonesia</small>
            </div>

            <nav class="p-3 flex-grow-1">
                <div class="small text-uppercase text-white-50 px-3 mb-2 fw-semibold" style="letter-spacing: 1px;">Menu Utama</div>
                <ul class="nav flex-column gap-1 mb-4">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            Dashboard
                        </a>
                    </li>
                </ul>

                <div class="small text-uppercase text-white-50 px-3 mb-2 fw-semibold" style="letter-spacing: 1px;">Kelola Data (CRUD)</div>
                <ul class="nav flex-column gap-1 mb-4">
                    <li class="nav-item">
                        <a href="{{ route('admin.profil.index') }}" class="admin-nav-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                            Profil Perusahaan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.produk.index') }}" class="admin-nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                            Produk Kulit
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.artikel.index') }}" class="admin-nav-link {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">
                            Artikel / Berita
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.galeri.index') }}" class="admin-nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                            Galeri
                        </a>
                    </li>
                </ul>

                <div class="small text-uppercase text-white-50 px-3 mb-2 fw-semibold" style="letter-spacing: 1px;">Laporan & Sistem</div>
                <ul class="nav flex-column gap-1">
                    <li class="nav-item">
                        <a href="{{ route('admin.laporan.produk') }}" class="admin-nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                            Laporan PDF Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('beranda') }}" target="_blank" class="admin-nav-link">
                            Lihat Website Publik
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="p-3 border-top border-white border-opacity-10">
                <div class="small text-white-50 mb-2 px-2">
                    Login sebagai:<br>
                    <strong class="text-white">{{ session('admin_name', 'Administrator') }}</strong>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main flex-grow-1 d-flex flex-column">
            <header class="admin-topbar bg-white border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar">
                        Menu
                    </button>
                    <div>
                        <h1 class="h5 fw-bold mb-0">@yield('page_title', 'Dashboard')</h1>
                        @hasSection('page_subtitle')
                            <small class="text-muted">@yield('page_subtitle')</small>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="badge rounded-pill text-bg-light border px-3 py-2 d-none d-sm-inline-block">
                        {{ session('admin_email', 'admin@youngilglobal.com') }}
                    </span>
                    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
                    </form>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="bg-white border-top px-4 py-3 text-muted small d-flex justify-content-between flex-wrap gap-2">
                <span>&copy; {{ date('Y') }} PT. Young Il Indonesia — Sistem Admin Company Profile</span>
                <span>Laravel {{ app()->version() }}</span>
            </footer>
        </div>
    </div>
</body>
</html>

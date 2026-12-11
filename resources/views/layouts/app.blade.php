<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pabrik Kulit Indonesia')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-leather">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('beranda') }}">
                @if ($profilPerusahaan?->logo_url)
                    <img src="{{ $profilPerusahaan->logo_url }}" alt="{{ $profilPerusahaan->nama_perusahaan }}" class="rounded me-2 object-fit-cover" style="width: 32px; height: 32px;">
                @endif
                <span>{{ $profilPerusahaan->nama_perusahaan ?? 'Pabrik Kulit' }}</span>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">Produk Kulit</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('galeri.*') ? 'active' : '' }}" href="{{ route('galeri.index') }}">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('artikel.*') ? 'active' : '' }}" href="{{ route('artikel.index') }}">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        @if (session()->has('admin_id'))
                            <a class="btn btn-sm btn-leather" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                        @else
                            <a class="btn btn-sm btn-outline-light" href="{{ route('admin.login') }}">Login Admin</a>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer-leather">
        <div class="container py-4 text-center">
            <h5>{{ $profilPerusahaan->nama_perusahaan ?? 'PT. Young Il Indonesia' }}</h5>
            <p class="mb-2">{{ $profilPerusahaan->deskripsi_singkat ?? 'Menyediakan jenis kulit pilihan untuk berbagai kebutuhan industri.' }}</p>
            <small>&copy; {{ date('Y') }} {{ $profilPerusahaan->nama_perusahaan ?? 'PT. Young Il Indonesia' }}</small>
        </div>
    </footer>
</body>
</html>

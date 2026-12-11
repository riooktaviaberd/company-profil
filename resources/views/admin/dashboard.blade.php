@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Administrator')
@section('page_subtitle', 'Ringkasan data dan menu pengelolaan sistem Company Profile')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 admin-stat-card">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Produk Kulit</div>
                <div class="display-6 fw-bold my-2" style="color: var(--leather-brown);">{{ $stats['produk'] }}</div>
                <a href="{{ route('admin.produk.index') }}" class="small text-decoration-none fw-semibold">
                    Kelola Produk &rarr;
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 admin-stat-card">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Artikel / Berita</div>
                <div class="display-6 fw-bold my-2" style="color: var(--leather-brown);">{{ $stats['artikel'] }}</div>
                <div class="small text-muted mb-1">{{ $stats['artikel_published'] }} dipublikasikan</div>
                <a href="{{ route('admin.artikel.index') }}" class="small text-decoration-none fw-semibold">
                    Kelola Artikel &rarr;
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 admin-stat-card">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Galeri Foto</div>
                <div class="display-6 fw-bold my-2" style="color: var(--leather-brown);">{{ $stats['galeri'] }}</div>
                <a href="{{ route('admin.galeri.index') }}" class="small text-decoration-none fw-semibold">
                    Kelola Galeri &rarr;
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 admin-stat-card">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Profil Perusahaan</div>
                <div class="display-6 fw-bold my-2" style="color: var(--leather-brown);">{{ $stats['profil'] }}</div>
                <a href="{{ route('admin.profil.index') }}" class="small text-decoration-none fw-semibold">
                    Kelola Profil &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h2 class="h6 fw-bold mb-0">Menu Pengelolaan Sistem</h2>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('admin.produk.create') }}" class="btn btn-leather w-100 text-start p-3">
                    <div class="fw-bold">+ Tambah Produk Kulit</div>
                    <small class="opacity-75">Input katalog kulit baru beserta foto produk</small>
                </a>
            </div>
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('admin.artikel.create') }}" class="btn btn-outline-dark w-100 text-start p-3">
                    <div class="fw-bold">+ Tulis Artikel / Berita</div>
                    <small class="text-muted">Publikasikan berita atau edukasi material kulit</small>
                </a>
            </div>
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('admin.galeri.create') }}" class="btn btn-outline-dark w-100 text-start p-3">
                    <div class="fw-bold">+ Upload Foto Galeri</div>
                    <small class="text-muted">Dokumentasi kegiatan produksi dan material</small>
                </a>
            </div>
            <div class="col-12 col-md-6 col-xl-6">
                <a href="{{ route('admin.profil.index') }}" class="btn btn-outline-secondary w-100 text-start p-3">
                    <div class="fw-bold">Kelola Profil Perusahaan</div>
                    <small class="text-muted">Perbarui informasi visi, misi, alamat, email, dan telepon</small>
                </a>
            </div>
            <div class="col-12 col-md-6 col-xl-6">
                <a href="{{ route('admin.laporan.produk') }}" class="btn btn-outline-primary w-100 text-start p-3">
                    <div class="fw-bold">Cetak Laporan PDF Produk Kulit</div>
                    <small class="text-muted">Export data katalog produk ke format PDF (DomPDF)</small>
                </a>
            </div>
        </div>
    </div>
</div>

@if ($profilAktif)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">Profil Perusahaan Aktif</h2>
            <a href="{{ route('admin.profil.edit', $profilAktif) }}" class="btn btn-sm btn-outline-secondary">Edit Profil</a>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="small text-muted">Nama Perusahaan</div>
                    <div class="fw-semibold">{{ $profilAktif->nama_perusahaan }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Email &amp; Telepon</div>
                    <div class="fw-semibold">{{ $profilAktif->email }} / {{ $profilAktif->telepon }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Alamat</div>
                    <div class="fw-semibold">{{ $profilAktif->alamat }}</div>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Produk Kulit Terbaru</h2>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Jenis</th>
                            <th class="text-end">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produkTerbaru as $item)
                            <tr>
                                <td><span class="badge text-bg-light border">{{ $item->kode_produk }}</span></td>
                                <td class="fw-semibold">{{ $item->nama_produk }}</td>
                                <td>{{ $item->jenis_kulit }}</td>
                                <td class="text-end">Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada data produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Artikel / Berita Terbaru</h2>
                <a href="{{ route('admin.artikel.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($artikelTerbaru as $artikel)
                            <tr>
                                <td class="fw-semibold">{{ \Illuminate\Support\Str::limit($artikel->judul, 40) }}</td>
                                <td>{{ $artikel->kategori }}</td>
                                <td>
                                    @if ($artikel->status === 'published')
                                        <span class="badge text-bg-success">Published</span>
                                    @else
                                        <span class="badge text-bg-secondary">Draft</span>
                                    @endif
                                </td>
                                <td>{{ $artikel->tanggal_publikasi?->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada data artikel.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

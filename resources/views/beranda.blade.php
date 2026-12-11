@extends('layouts.app')

@section('title', 'Beranda | Pabrik Kulit Indonesia')

@section('content')
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-75 py-5">
            <div class="col-lg-7">
                <span class="eyebrow">KUALITAS • KETELITIAN • KEPERCAYAAN</span>
                <h1 class="hero-title mt-3">
                    {{ $profil->tagline ?? 'Material Kulit yang Berkualitas untuk Kulit Terbaik' }}
                </h1>
                <p class="hero-description mt-3">
                    {{ $profil->deskripsi_singkat ?? 'Kami menyediakan berbagai jenis material kulit untuk kebutuhan industri sepatu, tas, aksesori, dan produk kerajinan dengan mengutamakan kualitas serta konsistensi.' }}
                </p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('produk.index') }}" class="btn btn-leather btn-lg">
                        Lihat Produk
                    </a>
                    <a href="{{ route('tentang') }}" class="btn btn-outline-light btn-lg">
                        Tentang Kami
                    </a>
                </div>
            </div>

            <div class="col-lg-5 mt-5 mt-lg-0">
                <div class="hero-card">
                    <div class="hero-card-icon">✦</div>
                    <p class="text-uppercase small mb-2">Material pilihan</p>
                    <h2>Karakter Alami, Kualitas Terjaga</h2>
                    <p class="mb-0">
                        Beragam tekstur dan jenis kulit untuk mendukung
                        kreativitas dan kebutuhan produksi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="text-center section-heading">
            <span class="eyebrow">MENGAPA MEMILIH KAMI?</span>
            <h2>Fokus pada Kualitas Material</h2>
            <p>Memahami kebutuhan produksi dimulai dari pemilihan bahan yang tepat.</p>
        </div>

        <div class="row g-4 mt-3">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">01</div>
                    <h4>Beragam Pilihan</h4>
                    <p>Berbagai jenis kulit dengan karakteristik dan tekstur yang berbeda.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">02</div>
                    <h4>Informasi Jelas</h4>
                    <p>Informasi jenis, warna, ukuran, dan harga untuk membantu pemilihan bahan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">03</div>
                    <h4>Berorientasi pada Kebutuhan</h4>
                    <p>Material untuk menunjang pembuatan sepatu, tas, dan produk kerajinan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($produkUnggulan->isNotEmpty())
<section class="section-space bg-light-leather">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="eyebrow">KATALOG UNGGULAN</span>
                <h2 class="fw-bold mb-0 mt-1">Produk Kulit Pilihan</h2>
            </div>
            <a href="{{ route('produk.index') }}" class="btn btn-outline-dark btn-sm">Lihat Semua Produk &rarr;</a>
        </div>

        <div class="row g-4">
            @foreach ($produkUnggulan as $produk)
                <div class="col-12 col-sm-6 col-lg-3">
                    <article class="product-card h-100">
                        <div class="product-image-wrapper">
                            <img
                                src="{{ $produk->gambar_url }}"
                                alt="{{ $produk->nama_produk }}"
                                class="product-image"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >
                            <div class="image-fallback">Material Kulit {{ $produk->kode_produk }}</div>
                        </div>
                        <div class="product-body">
                            <span class="product-code d-inline-block mb-2">{{ $produk->kode_produk }}</span>
                            <h5 class="mb-1">{{ $produk->nama_produk }}</h5>
                            <p class="product-type mb-2">{{ $produk->jenis_kulit }} &bull; {{ $produk->warna }}</p>
                            <div class="product-price">
                                Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($artikelTerbaru->isNotEmpty())
<section class="section-space">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="eyebrow">BERITA &amp; EDUKASI</span>
                <h2 class="fw-bold mb-0 mt-1">Artikel Terbaru</h2>
            </div>
            <a href="{{ route('artikel.index') }}" class="btn btn-outline-dark btn-sm">Semua Artikel &rarr;</a>
        </div>

        <div class="row g-4">
            @foreach ($artikelTerbaru as $artikel)
                <div class="col-md-4">
                    <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        @if ($artikel->gambar_url)
                            <img src="{{ $artikel->gambar_url }}" alt="{{ $artikel->judul }}" class="card-img-top object-fit-cover" style="height: 200px;" onerror="this.style.display='none';">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge text-bg-light border">{{ $artikel->kategori }}</span>
                                <small class="text-muted">{{ $artikel->tanggal_publikasi?->format('d M Y') }}</small>
                            </div>
                            <h3 class="h6 fw-bold">{{ $artikel->judul }}</h3>
                            <p class="small text-muted flex-grow-1">
                                {{ $artikel->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($artikel->konten), 110) }}
                            </p>
                            <a href="{{ route('artikel.show', $artikel->slug) }}" class="small fw-semibold text-decoration-none">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection

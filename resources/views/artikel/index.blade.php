@extends('layouts.app')

@section('title', 'Artikel & Berita | Pabrik Kulit Indonesia')

@section('content')
<section class="page-banner">
    <div class="container py-5">
        <span class="eyebrow">BERITA &amp; EDUKASI</span>
        <h1 class="mt-2">Artikel Perusahaan</h1>
        <p class="mb-0">Informasi terbaru seputar industri kulit, proses produksi, dan tips pemilihan material.</p>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="row g-4">
            @forelse ($artikels as $artikel)
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        @if ($artikel->gambar_url)
                            <img src="{{ $artikel->gambar_url }}" alt="{{ $artikel->judul }}" class="card-img-top object-fit-cover" style="height: 210px;" onerror="this.style.display='none';">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge text-bg-light border">{{ $artikel->kategori }}</span>
                                <small class="text-muted">{{ $artikel->tanggal_publikasi?->format('d M Y') }}</small>
                            </div>
                            <h2 class="h5 fw-bold">{{ $artikel->judul }}</h2>
                            <p class="text-muted small flex-grow-1">
                                {{ $artikel->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($artikel->konten), 120) }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <small class="text-muted">Oleh {{ $artikel->penulis }}</small>
                                <a href="{{ route('artikel.show', $artikel->slug) }}" class="small fw-semibold text-decoration-none">
                                    Baca &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <h3>Belum Ada Artikel</h3>
                        <p class="text-muted mb-0">Artikel atau berita belum dipublikasikan.</p>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($artikels->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $artikels->links() }}
            </div>
        @endif
    </div>
</section>
@endsection

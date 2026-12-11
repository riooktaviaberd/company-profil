@extends('layouts.app')

@section('title', 'Galeri | Pabrik Kulit Indonesia')

@section('content')
<section class="page-banner">
    <div class="container py-5">
        <span class="eyebrow">DOKUMENTASI</span>
        <h1 class="mt-2">Galeri Perusahaan</h1>
        <p class="mb-0">Koleksi visual material kulit, proses inspeksi kualitas, dan aktivitas produksi.</p>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="row g-4">
            @forelse ($galeris as $item)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="product-image-wrapper">
                            <img
                                src="{{ $item->gambar_url }}"
                                alt="{{ $item->judul }}"
                                class="product-image"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >
                            <div class="image-fallback">{{ $item->judul }}</div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge text-bg-light border">{{ $item->kategori }}</span>
                                @if ($item->tanggal_kegiatan)
                                    <small class="text-muted">{{ $item->tanggal_kegiatan->format('d M Y') }}</small>
                                @endif
                            </div>
                            <h2 class="h6 fw-bold mb-1">{{ $item->judul }}</h2>
                            <p class="small text-muted mb-0">{{ $item->deskripsi ?: 'Dokumentasi kegiatan perusahaan.' }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <h3>Belum Ada Foto Galeri</h3>
                        <p class="text-muted mb-0">Dokumentasi foto belum tersedia.</p>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($galeris->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $galeris->links() }}
            </div>
        @endif
    </div>
</section>
@endsection

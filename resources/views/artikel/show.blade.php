@extends('layouts.app')

@section('title', $artikel->judul . ' | Pabrik Kulit Indonesia')

@section('content')
<section class="page-banner">
    <div class="container py-5">
        <span class="eyebrow">{{ strtoupper($artikel->kategori) }}</span>
        <h1 class="mt-2 h2 fw-bold">{{ $artikel->judul }}</h1>
        <p class="mb-0">
            Ditulis oleh {{ $artikel->penulis }} &bull; {{ $artikel->tanggal_publikasi?->format('d F Y') }}
        </p>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                @if ($artikel->gambar_url)
                    <img src="{{ $artikel->gambar_url }}" alt="{{ $artikel->judul }}" class="img-fluid rounded-4 mb-4 w-100 object-fit-cover" style="max-height: 420px;" onerror="this.style.display='none';">
                @endif

                <div class="article-content fs-6">
                    {!! nl2br(e($artikel->konten)) !!}
                </div>

                <div class="mt-5 pt-4 border-top">
                    <a href="{{ route('artikel.index') }}" class="btn btn-outline-secondary">&larr; Kembali ke Daftar Artikel</a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3">
                        <h3 class="h6 fw-bold mb-0">Artikel Lainnya</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse ($artikelLainnya as $lain)
                            <a href="{{ route('artikel.show', $lain->slug) }}" class="list-group-item list-group-item-action py-3">
                                <div class="fw-semibold small">{{ $lain->judul }}</div>
                                <small class="text-muted">{{ $lain->tanggal_publikasi?->format('d M Y') }}</small>
                            </a>
                        @empty
                            <div class="list-group-item text-muted small py-3">Tidak ada artikel lainnya.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

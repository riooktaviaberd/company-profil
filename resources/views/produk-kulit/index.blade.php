@extends('layouts.app')

@section('title', 'Produk Kulit')

@section('content')
<section class="product-page">
    <div class="container py-5">

        <div class="product-heading text-center mb-5">
            <span class="eyebrow">KOLEKSI KAMI</span>
            <h1 class="section-title fw-bold mt-2">Produk Kulit Pilihan</h1>
            <p class="section-description text-muted mx-auto" style="max-width: 620px;">
                Temukan beragam material kulit untuk kebutuhan
                industri, kerajinan, furnitur, dan fashion.
            </p>
        </div>

        @forelse ($produkKulit as $produk)
            @if ($loop->first)
                <div class="row g-4">
            @endif

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <article class="product-card h-100 d-flex flex-column">
                    <div class="product-image-wrapper">
                        <img
                            src="{{ $produk->gambar_url }}"
                            alt="{{ $produk->nama_produk }}"
                            class="product-image"
                            loading="lazy"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <div class="image-fallback">
                            {{ $produk->nama_produk }}
                        </div>
                    </div>

                    <div class="product-body d-flex flex-column flex-grow-1">
                        <div class="mb-2">
                            <span class="product-code">KODE: {{ $produk->kode_produk }}</span>
                        </div>

                        <h5 class="mb-2">{{ $produk->nama_produk }}</h5>

                        <p class="product-description">
                            {{ $produk->deskripsi ?: 'Material kulit pilihan untuk berbagai kebutuhan.' }}
                        </p>

                        <div class="product-details mt-auto">
                            <div>
                                <span>Jenis kulit</span>
                                <strong>{{ $produk->jenis_kulit }}</strong>
                            </div>
                            <div>
                                <span>Warna</span>
                                <strong>{{ $produk->warna ?: '-' }}</strong>
                            </div>
                            <div>
                                <span>Ketebalan</span>
                                <strong>{{ $produk->ketebalan ?: '-' }}</strong>
                            </div>
                            <div>
                                <span>Ukuran</span>
                                <strong>{{ $produk->ukuran ?: '-' }}</strong>
                            </div>
                        </div>

                        <div class="product-price pt-3 d-flex justify-content-between align-items-center">
                            <span class="small fw-normal text-muted">Harga</span>
                            <strong>Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </article>
            </div>

            @if ($loop->last)
                </div>
            @endif
        @empty
            <div class="empty-state">
                <h2>Produk Belum Tersedia</h2>
                <p class="text-muted mb-0">Data produk belum ditemukan di database.</p>
            </div>
        @endforelse

    </div>
</section>
@endsection

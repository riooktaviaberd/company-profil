@extends('layouts.app')

@section('title', 'Tentang Kami | Pabrik Kulit Indonesia')

@section('content')
<section class="page-banner">
    <div class="container py-5">
        <span class="eyebrow">TENTANG KAMI</span>
        <h1 class="mt-2">Mengenal {{ $profil->nama_perusahaan ?? 'PT. Young Il Indonesia' }}</h1>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-visual">
                    <span>LEATHER MATERIAL</span>
                    <h2>{{ $profil->tagline ?? 'Kualitas Dimulai dari Bahan yang Tepat' }}</h2>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="eyebrow">PROFIL PERUSAHAAN</span>
                <h2 class="mt-2">Mendukung Industri Berbasis Kulit</h2>
                <div class="mb-3">
                    {!! nl2br(e($profil->tentang_perusahaan ?? "PT. Young Il Indonesia merupakan perusahaan yang berfokus pada penyediaan material kulit untuk berbagai kebutuhan produksi, khususnya sepatu, tas, dan aksesori.")) !!}
                </div>

                <h5 class="mt-4">Visi</h5>
                <p>{{ $profil->visi ?? 'Menjadi penyedia material kulit yang mengutamakan kualitas dan kepercayaan pada pelanggan.' }}</p>

                <h5>Misi</h5>
                <p>{{ $profil->misi ?? 'Menyediakan informasi produk yang jelas serta mendukung kebutuhan industri kreatif dan manufaktur.' }}</p>
            </div>
        </div>
    </div>
</section>
@endsection

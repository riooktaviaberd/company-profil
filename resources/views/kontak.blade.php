@extends('layouts.app')

@section('title', 'Kontak | Pabrik Kulit Indonesia')

@section('content')
<section class="page-banner">
    <div class="container py-5">
        <span class="eyebrow">HUBUNGI KAMI</span>
        <h1 class="mt-2">Kontak Perusahaan</h1>
        <p class="mb-0">{{ $profil->telepon ?? '021-12345678' }}</p>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="feature-icon">01</div>
                    <h4>Alamat</h4>
                    <p>{{ $profil->alamat ?? 'Sukamurni, Kec. Balaraja, Kabupaten Tangerang, Banten 15610' }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="feature-icon">02</div>
                    <h4>Email</h4>
                    <p>{{ $profil->email ?? 'ga.admin@youngilglobal.com' }}</p>
                    <small class="text-secondary">Contact email for inquiries.</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="feature-icon">03</div>
                    <h4>Telepon</h4>
                    <p>{{ $profil->telepon ?? '021-12345678' }}</p>
                    <small class="text-secondary">Contact phone number for inquiries.</small>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@php
    $isEdit = isset($profil);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="nama_perusahaan" class="form-label fw-semibold">Nama Perusahaan <span class="text-danger">*</span></label>
        <input
            type="text"
            id="nama_perusahaan"
            name="nama_perusahaan"
            value="{{ old('nama_perusahaan', $profil->nama_perusahaan ?? '') }}"
            class="form-control @error('nama_perusahaan') is-invalid @enderror"
            placeholder="Contoh: PT. Young Il Indonesia"
            required
        >
        @error('nama_perusahaan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="tagline" class="form-label fw-semibold">Tagline / Slogan</label>
        <input
            type="text"
            id="tagline"
            name="tagline"
            value="{{ old('tagline', $profil->tagline ?? '') }}"
            class="form-control @error('tagline') is-invalid @enderror"
            placeholder="Contoh: Material Kulit yang Berkualitas untuk Kulit Terbaik"
        >
        @error('tagline')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label fw-semibold">Email Perusahaan <span class="text-danger">*</span></label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $profil->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="ga.admin@youngilglobal.com"
            required
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="telepon" class="form-label fw-semibold">Telepon <span class="text-danger">*</span></label>
        <input
            type="text"
            id="telepon"
            name="telepon"
            value="{{ old('telepon', $profil->telepon ?? '') }}"
            class="form-control @error('telepon') is-invalid @enderror"
            placeholder="021-12345678"
            required
        >
        @error('telepon')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="alamat" class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
        <textarea
            id="alamat"
            name="alamat"
            rows="2"
            class="form-control @error('alamat') is-invalid @enderror"
            required
        >{{ old('alamat', $profil->alamat ?? '') }}</textarea>
        @error('alamat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi_singkat" class="form-label fw-semibold">Deskripsi Singkat (Hero &amp; Footer)</label>
        <textarea
            id="deskripsi_singkat"
            name="deskripsi_singkat"
            rows="2"
            class="form-control @error('deskripsi_singkat') is-invalid @enderror"
        >{{ old('deskripsi_singkat', $profil->deskripsi_singkat ?? '') }}</textarea>
        @error('deskripsi_singkat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="tentang_perusahaan" class="form-label fw-semibold">Tentang Perusahaan <span class="text-danger">*</span></label>
        <textarea
            id="tentang_perusahaan"
            name="tentang_perusahaan"
            rows="4"
            class="form-control @error('tentang_perusahaan') is-invalid @enderror"
            required
        >{{ old('tentang_perusahaan', $profil->tentang_perusahaan ?? '') }}</textarea>
        @error('tentang_perusahaan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="visi" class="form-label fw-semibold">Visi <span class="text-danger">*</span></label>
        <textarea
            id="visi"
            name="visi"
            rows="3"
            class="form-control @error('visi') is-invalid @enderror"
            required
        >{{ old('visi', $profil->visi ?? '') }}</textarea>
        @error('visi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="misi" class="form-label fw-semibold">Misi <span class="text-danger">*</span></label>
        <textarea
            id="misi"
            name="misi"
            rows="3"
            class="form-control @error('misi') is-invalid @enderror"
            required
        >{{ old('misi', $profil->misi ?? '') }}</textarea>
        @error('misi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="logo" class="form-label fw-semibold">Logo Perusahaan (Opsional)</label>
        <input
            type="file"
            id="logo"
            name="logo"
            accept=".jpg,.jpeg,.png,.webp"
            class="form-control @error('logo') is-invalid @enderror"
        >
        <small class="text-muted">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
        @error('logo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($isEdit && $profil->logo_url)
            <div class="mt-2">
                <img src="{{ $profil->logo_url }}" alt="{{ $profil->nama_perusahaan }}" class="img-thumbnail" style="max-height: 100px;">
            </div>
        @endif
    </div>

    <div class="col-md-4 d-flex align-items-center">
        <div class="form-check form-switch mt-3">
            <input
                class="form-check-input"
                type="checkbox"
                id="is_active"
                name="is_active"
                value="1"
                @checked(old('is_active', $profil->is_active ?? true))
            >
            <label class="form-check-label fw-semibold" for="is_active">Jadikan Profil Aktif di Website</label>
        </div>
    </div>
</div>

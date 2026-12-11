@php
    $isEdit = isset($galeri);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="judul" class="form-label fw-semibold">Judul Foto <span class="text-danger">*</span></label>
        <input
            type="text"
            id="judul"
            name="judul"
            value="{{ old('judul', $galeri->judul ?? '') }}"
            class="form-control @error('judul') is-invalid @enderror"
            placeholder="Contoh: Inspeksi Kualitas Kulit"
            required
        >
        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
        <input
            type="text"
            id="kategori"
            name="kategori"
            value="{{ old('kategori', $galeri->kategori ?? '') }}"
            class="form-control @error('kategori') is-invalid @enderror"
            placeholder="Contoh: Produksi"
            required
        >
        @error('kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="tanggal_kegiatan" class="form-label fw-semibold">Tanggal</label>
        <input
            type="date"
            id="tanggal_kegiatan"
            name="tanggal_kegiatan"
            value="{{ old('tanggal_kegiatan', isset($galeri) && $galeri->tanggal_kegiatan ? $galeri->tanggal_kegiatan->format('Y-m-d') : date('Y-m-d')) }}"
            class="form-control @error('tanggal_kegiatan') is-invalid @enderror"
        >
        @error('tanggal_kegiatan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="3"
            class="form-control @error('deskripsi') is-invalid @enderror"
            placeholder="Keterangan singkat foto..."
        >{{ old('deskripsi', $galeri->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="gambar" class="form-label fw-semibold">
            Upload Foto @if (! $isEdit)<span class="text-danger">*</span>@endif
        </label>
        <input
            type="file"
            id="gambar"
            name="gambar"
            accept=".jpg,.jpeg,.png,.webp"
            class="form-control @error('gambar') is-invalid @enderror"
            @if (! $isEdit) required @endif
        >
        <small class="text-muted">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.{{ $isEdit ? ' Kosongkan jika tidak ingin mengganti foto.' : '' }}</small>
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($isEdit && $galeri->gambar_url)
            <div class="mt-3">
                <div class="small text-muted mb-1">Foto saat ini:</div>
                <img src="{{ $galeri->gambar_url }}" alt="{{ $galeri->judul }}" class="img-thumbnail" style="max-height: 160px;">
            </div>
        @endif
    </div>
</div>

@php
    $isEdit = isset($artikel);
@endphp

<div class="row g-3">
    <div class="col-md-8">
        <label for="judul" class="form-label fw-semibold">Judul Artikel <span class="text-danger">*</span></label>
        <input
            type="text"
            id="judul"
            name="judul"
            value="{{ old('judul', $artikel->judul ?? '') }}"
            class="form-control @error('judul') is-invalid @enderror"
            placeholder="Masukkan judul artikel atau berita..."
            required
        >
        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
        <input
            type="text"
            id="kategori"
            name="kategori"
            value="{{ old('kategori', $artikel->kategori ?? '') }}"
            class="form-control @error('kategori') is-invalid @enderror"
            placeholder="Contoh: Berita Perusahaan"
            required
        >
        @error('kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="penulis" class="form-label fw-semibold">Penulis <span class="text-danger">*</span></label>
        <input
            type="text"
            id="penulis"
            name="penulis"
            value="{{ old('penulis', $artikel->penulis ?? session('admin_name', 'Administrator')) }}"
            class="form-control @error('penulis') is-invalid @enderror"
            required
        >
        @error('penulis')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="tanggal_publikasi" class="form-label fw-semibold">Tanggal Publikasi <span class="text-danger">*</span></label>
        <input
            type="date"
            id="tanggal_publikasi"
            name="tanggal_publikasi"
            value="{{ old('tanggal_publikasi', isset($artikel) && $artikel->tanggal_publikasi ? $artikel->tanggal_publikasi->format('Y-m-d') : date('Y-m-d')) }}"
            class="form-control @error('tanggal_publikasi') is-invalid @enderror"
            required
        >
        @error('tanggal_publikasi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="published" @selected(old('status', $artikel->status ?? 'published') === 'published')>Published</option>
            <option value="draft" @selected(old('status', $artikel->status ?? '') === 'draft')>Draft</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="ringkasan" class="form-label fw-semibold">Ringkasan Singkat</label>
        <textarea
            id="ringkasan"
            name="ringkasan"
            rows="2"
            class="form-control @error('ringkasan') is-invalid @enderror"
            placeholder="Ringkasan singkat artikel (opsional)..."
        >{{ old('ringkasan', $artikel->ringkasan ?? '') }}</textarea>
        @error('ringkasan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="konten" class="form-label fw-semibold">Isi Artikel <span class="text-danger">*</span></label>
        <textarea
            id="konten"
            name="konten"
            rows="7"
            class="form-control @error('konten') is-invalid @enderror"
            placeholder="Tulis isi lengkap artikel..."
            required
        >{{ old('konten', $artikel->konten ?? '') }}</textarea>
        @error('konten')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="gambar" class="form-label fw-semibold">Gambar Sampul Artikel</label>
        <input
            type="file"
            id="gambar"
            name="gambar"
            accept=".jpg,.jpeg,.png,.webp"
            class="form-control @error('gambar') is-invalid @enderror"
        >
        <small class="text-muted">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.{{ $isEdit ? ' Kosongkan jika tidak ingin mengganti gambar.' : '' }}</small>
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($isEdit && $artikel->gambar_url)
            <div class="mt-3">
                <div class="small text-muted mb-1">Gambar saat ini:</div>
                <img src="{{ $artikel->gambar_url }}" alt="{{ $artikel->judul }}" class="img-thumbnail" style="max-height: 150px;" onerror="this.style.display='none';">
            </div>
        @endif
    </div>
</div>

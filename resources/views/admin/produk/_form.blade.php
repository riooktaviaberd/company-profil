@php
    $isEdit = isset($produk);
@endphp

<div class="row g-3">
    <div class="col-md-4">
        <label for="kode_produk" class="form-label fw-semibold">Kode Produk <span class="text-danger">*</span></label>
        <input
            type="text"
            id="kode_produk"
            name="kode_produk"
            value="{{ old('kode_produk', $produk->kode_produk ?? '') }}"
            class="form-control @error('kode_produk') is-invalid @enderror"
            placeholder="Contoh: LK011"
            required
        >
        @error('kode_produk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="nama_produk" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
        <input
            type="text"
            id="nama_produk"
            name="nama_produk"
            value="{{ old('nama_produk', $produk->nama_produk ?? '') }}"
            class="form-control @error('nama_produk') is-invalid @enderror"
            placeholder="Contoh: Full Grain Leather"
            required
        >
        @error('nama_produk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="jenis_kulit" class="form-label fw-semibold">Jenis Kulit <span class="text-danger">*</span></label>
        <input
            type="text"
            id="jenis_kulit"
            name="jenis_kulit"
            value="{{ old('jenis_kulit', $produk->jenis_kulit ?? '') }}"
            class="form-control @error('jenis_kulit') is-invalid @enderror"
            placeholder="Contoh: Full Grain"
            required
        >
        @error('jenis_kulit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="warna" class="form-label fw-semibold">Warna <span class="text-danger">*</span></label>
        <input
            type="text"
            id="warna"
            name="warna"
            value="{{ old('warna', $produk->warna ?? '') }}"
            class="form-control @error('warna') is-invalid @enderror"
            placeholder="Contoh: Black / Brown"
            required
        >
        @error('warna')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="ketebalan" class="form-label fw-semibold">Ketebalan <span class="text-danger">*</span></label>
        <input
            type="text"
            id="ketebalan"
            name="ketebalan"
            value="{{ old('ketebalan', $produk->ketebalan ?? '') }}"
            class="form-control @error('ketebalan') is-invalid @enderror"
            placeholder="Contoh: 1.4 - 1.6 mm"
            required
        >
        @error('ketebalan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="ukuran" class="form-label fw-semibold">Ukuran / Satuan <span class="text-danger">*</span></label>
        <input
            type="text"
            id="ukuran"
            name="ukuran"
            value="{{ old('ukuran', $produk->ukuran ?? '') }}"
            class="form-control @error('ukuran') is-invalid @enderror"
            placeholder="Contoh: Per lembar"
            required
        >
        @error('ukuran')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
        <input
            type="number"
            step="0.01"
            min="0"
            id="harga"
            name="harga"
            value="{{ old('harga', $produk->harga ?? '') }}"
            class="form-control @error('harga') is-invalid @enderror"
            placeholder="250000"
            required
        >
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="4"
            class="form-control @error('deskripsi') is-invalid @enderror"
            placeholder="Jelaskan karakteristik dan kegunaan material kulit..."
            required
        >{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="gambar" class="form-label fw-semibold">
            Gambar Produk @if (! $isEdit)<span class="text-danger">*</span>@endif
        </label>
        <input
            type="file"
            id="gambar"
            name="gambar"
            accept=".jpg,.jpeg,.png,.webp"
            class="form-control @error('gambar') is-invalid @enderror"
            @if (! $isEdit) required @endif
        >
        <small class="text-muted">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.{{ $isEdit ? ' Kosongkan jika tidak ingin mengganti gambar.' : '' }}</small>
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($isEdit && $produk->gambar_url)
            <div class="mt-3">
                <div class="small text-muted mb-1">Gambar saat ini:</div>
                <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}" class="img-thumbnail" style="max-height: 150px;" onerror="this.style.display='none';">
            </div>
        @endif
    </div>
</div>

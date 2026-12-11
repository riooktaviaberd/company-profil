@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('page_title', 'Kelola Galeri Foto')
@section('page_subtitle', 'Dokumentasi material kulit, proses produksi, dan fasilitas perusahaan')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form action="{{ route('admin.galeri.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control form-control-sm"
                style="width: 220px;"
                placeholder="Cari judul atau deskripsi..."
            >
            <select name="kategori" class="form-select form-select-sm" style="width: 170px;">
                <option value="">Semua Kategori</option>
                @foreach ($daftarKategori as $kat)
                    <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ $kat }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
            @if (request()->filled('q') || request()->filled('kategori'))
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-sm btn-light border">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.galeri.create') }}" class="btn btn-sm btn-leather">
            + Upload Foto Galeri
        </a>
    </div>

    <div class="card-body">
        <div class="row g-4">
            @forelse ($galeris as $galeri)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card h-100 border">
                        @if ($galeri->gambar_url)
                            <img
                                src="{{ $galeri->gambar_url }}"
                                alt="{{ $galeri->judul }}"
                                class="card-img-top object-fit-cover"
                                style="height: 200px;"
                                onerror="this.style.display='none';"
                            >
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge text-bg-light border">{{ $galeri->kategori }}</span>
                                <small class="text-muted">{{ $galeri->tanggal_kegiatan?->format('d/m/Y') }}</small>
                            </div>
                            <h3 class="h6 fw-bold mb-1">{{ $galeri->judul }}</h3>
                            <p class="small text-muted mb-0">{{ $galeri->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                        </div>
                        <div class="card-footer bg-white d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.galeri.edit', $galeri) }}" class="btn btn-sm btn-outline-warning">Ubah</a>
                            <form action="{{ route('admin.galeri.destroy', $galeri) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    Belum ada foto di galeri.
                </div>
            @endforelse
        </div>
    </div>

    @if ($galeris->hasPages())
        <div class="card-footer bg-white">
            {{ $galeris->links() }}
        </div>
    @endif
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Kelola Artikel / Berita')
@section('page_title', 'Kelola Artikel & Berita')
@section('page_subtitle', 'Kelola berita perusahaan dan edukasi material kulit')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form action="{{ route('admin.artikel.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control form-control-sm"
                style="width: 220px;"
                placeholder="Cari judul, kategori..."
            >
            <select name="status" class="form-select form-select-sm" style="width: 150px;">
                <option value="">Semua Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
            @if (request()->filled('q') || request()->filled('status'))
                <a href="{{ route('admin.artikel.index') }}" class="btn btn-sm btn-light border">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.artikel.create') }}" class="btn btn-sm btn-leather">
            + Tambah Artikel
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="70">Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-center" width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($artikels as $artikel)
                    <tr>
                        <td>
                            @if ($artikel->gambar_url)
                                <img src="{{ $artikel->gambar_url }}" alt="{{ $artikel->judul }}" class="rounded border object-fit-cover" style="width: 56px; height: 42px;" onerror="this.style.display='none';">
                            @else
                                <span class="badge text-bg-light border">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $artikel->judul }}</div>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($artikel->ringkasan ?: strip_tags($artikel->konten), 60) }}</small>
                        </td>
                        <td>{{ $artikel->kategori }}</td>
                        <td>{{ $artikel->penulis }}</td>
                        <td>{{ $artikel->tanggal_publikasi?->format('d/m/Y') }}</td>
                        <td>
                            @if ($artikel->status === 'published')
                                <span class="badge text-bg-success">Published</span>
                            @else
                                <span class="badge text-bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.artikel.edit', $artikel) }}" class="btn btn-sm btn-outline-warning">Ubah</a>
                                <form action="{{ route('admin.artikel.destroy', $artikel) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">Belum ada data artikel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($artikels->hasPages())
        <div class="card-footer bg-white">
            {{ $artikels->links() }}
        </div>
    @endif
</div>
@endsection

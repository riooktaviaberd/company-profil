@extends('layouts.admin')

@section('title', 'Kelola Produk Kulit')
@section('page_title', 'Kelola Produk Kulit')
@section('page_subtitle', 'Daftar material kulit yang tampil pada halaman katalog publik')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form action="{{ route('admin.produk.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control form-control-sm"
                style="width: 220px;"
                placeholder="Cari nama, kode, warna..."
            >
            <select name="jenis_kulit" class="form-select form-select-sm" style="width: 180px;">
                <option value="">Semua Jenis Kulit</option>
                @foreach ($daftarJenis as $jenis)
                    <option value="{{ $jenis }}" @selected(request('jenis_kulit') === $jenis)>{{ $jenis }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
            @if (request()->filled('q') || request()->filled('jenis_kulit'))
                <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-light border">Reset</a>
            @endif
        </form>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.laporan.produk.pdf', ['jenis_kulit' => request('jenis_kulit')]) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                Cetak PDF
            </a>
            <a href="{{ route('admin.produk.create') }}" class="btn btn-sm btn-leather">
                + Tambah Produk
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="70">Gambar</th>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Jenis Kulit</th>
                    <th>Warna / Tebal</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center" width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produkKulits as $produk)
                    <tr>
                        <td>
                            @if ($produk->gambar_url)
                                <img
                                    src="{{ $produk->gambar_url }}"
                                    alt="{{ $produk->nama_produk }}"
                                    class="rounded border object-fit-cover"
                                    style="width: 56px; height: 42px;"
                                    onerror="this.style.display='none';"
                                >
                            @endif
                        </td>
                        <td><span class="badge text-bg-light border">{{ $produk->kode_produk }}</span></td>
                        <td>
                            <div class="fw-semibold">{{ $produk->nama_produk }}</div>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($produk->deskripsi, 50) }}</small>
                        </td>
                        <td>{{ $produk->jenis_kulit }}</td>
                        <td>
                            <div>{{ $produk->warna }}</div>
                            <small class="text-muted">{{ $produk->ketebalan }} &bull; {{ $produk->ukuran }}</small>
                        </td>
                        <td class="text-end fw-semibold">
                            Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-sm btn-outline-warning">
                                    Ubah
                                </a>
                                <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk {{ $produk->nama_produk }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            Belum ada data produk kulit.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($produkKulits->hasPages())
        <div class="card-footer bg-white">
            {{ $produkKulits->links() }}
        </div>
    @endif
</div>
@endsection

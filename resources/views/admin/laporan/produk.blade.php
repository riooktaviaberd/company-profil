@extends('layouts.admin')

@section('title', 'Laporan PDF Produk Kulit')
@section('page_title', 'Laporan Data Produk Kulit')
@section('page_subtitle', 'Pratinjau dan export data produk kulit ke format PDF menggunakan DomPDF')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form action="{{ route('admin.laporan.produk') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <label for="jenis_kulit" class="small fw-semibold text-muted mb-0">Filter Jenis Kulit:</label>
            <select name="jenis_kulit" id="jenis_kulit" class="form-select form-select-sm" style="width: 200px;">
                <option value="">Semua Jenis Kulit</option>
                @foreach ($daftarJenis as $jenis)
                    <option value="{{ $jenis }}" @selected($jenisKulit === $jenis)>{{ $jenis }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-outline-secondary">Terapkan</button>
            @if ($jenisKulit !== '')
                <a href="{{ route('admin.laporan.produk') }}" class="btn btn-sm btn-light border">Reset</a>
            @endif
        </form>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.laporan.produk.pdf', ['jenis_kulit' => $jenisKulit]) }}" target="_blank" class="btn btn-sm btn-leather">
                Preview / Cetak PDF
            </a>
            <a href="{{ route('admin.laporan.produk.pdf', ['jenis_kulit' => $jenisKulit, 'download' => 1]) }}" class="btn btn-sm btn-outline-primary">
                Download PDF
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center" width="50">No</th>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Jenis Kulit</th>
                    <th>Warna</th>
                    <th>Ketebalan</th>
                    <th>Ukuran</th>
                    <th class="text-end">Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produkKulits as $index => $produk)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $produk->kode_produk }}</td>
                        <td class="fw-semibold">{{ $produk->nama_produk }}</td>
                        <td>{{ $produk->jenis_kulit }}</td>
                        <td>{{ $produk->warna }}</td>
                        <td>{{ $produk->ketebalan }}</td>
                        <td>{{ $produk->ukuran }}</td>
                        <td class="text-end">Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada data produk untuk dilaporkan.</td>
                    </tr>
                @endforelse
            </tbody>
            @if ($produkKulits->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="7" class="text-end">Total Item: {{ $produkKulits->count() }} Produk | Rata-rata Harga:</td>
                        <td class="text-end">Rp {{ number_format((float) $produkKulits->avg('harga'), 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection

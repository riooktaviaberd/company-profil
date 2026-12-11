<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk Kulit</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #2b221e;
            margin: 0;
            padding: 0;
        }
        .header {
            border-bottom: 3px solid #302019;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0 0 4px 0;
            font-size: 18px;
            color: #302019;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
            color: #5c4d45;
        }
        .report-title {
            text-align: center;
            margin-bottom: 14px;
        }
        .report-title h2 {
            margin: 0;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #68452f;
        }
        .meta {
            width: 100%;
            margin-bottom: 12px;
            font-size: 10px;
        }
        .meta td {
            padding: 2px 0;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table.data-table thead {
            display: table-header-group;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #cbbba9;
            padding: 6px 8px;
            vertical-align: top;
        }
        table.data-table th {
            background-color: #302019;
            color: #ffffff;
            text-align: left;
            font-size: 10px;
        }
        table.data-table tbody tr:nth-child(even) {
            background-color: #fbf8f3;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .summary {
            margin-top: 8px;
            font-size: 10px;
        }
        .signature {
            width: 100%;
            margin-top: 24px;
        }
        .signature td {
            width: 65%;
        }
        .signature .sign-box {
            width: 35%;
            text-align: center;
        }
        .signature .sign-space {
            height: 55px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $profil->nama_perusahaan ?? 'PT. Young Il Indonesia' }}</h1>
        <p>{{ $profil->alamat ?? 'Sukamurni, Kec. Balaraja, Kabupaten Tangerang, Banten 15610' }}</p>
        <p>Email: {{ $profil->email ?? 'ga.admin@youngilglobal.com' }} | Telp: {{ $profil->telepon ?? '021-12345678' }}</p>
    </div>

    <div class="report-title">
        <h2>Laporan Katalog Produk Kulit</h2>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Filter Jenis Kulit:</strong> {{ $jenisKulit !== '' ? $jenisKulit : 'Semua Jenis Kulit' }}</td>
            <td class="text-right"><strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}</td>
        </tr>
        <tr>
            <td><strong>Total Data:</strong> {{ $produkKulits->count() }} Produk</td>
            <td class="text-right"><strong>Dicetak Oleh:</strong> {{ $dicetakOleh }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" width="28">No</th>
                <th width="65">Kode</th>
                <th width="140">Nama Produk</th>
                <th width="95">Jenis Kulit</th>
                <th width="85">Warna</th>
                <th width="85">Ketebalan</th>
                <th width="75">Ukuran</th>
                <th class="text-right" width="95">Harga (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produkKulits as $index => $produk)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $produk->kode_produk }}</td>
                    <td>
                        <strong>{{ $produk->nama_produk }}</strong><br>
                        <span style="color: #6b5e56; font-size: 9px;">{{ $produk->deskripsi }}</span>
                    </td>
                    <td>{{ $produk->jenis_kulit }}</td>
                    <td>{{ $produk->warna }}</td>
                    <td>{{ $produk->ketebalan }}</td>
                    <td>{{ $produk->ukuran }}</td>
                    <td class="text-right">Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data produk kulit.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($produkKulits->isNotEmpty())
        <div class="summary">
            <strong>Ringkasan:</strong>
            Harga Terendah: Rp {{ number_format((float) $produkKulits->min('harga'), 0, ',', '.') }} |
            Harga Tertinggi: Rp {{ number_format((float) $produkKulits->max('harga'), 0, ',', '.') }} |
            Rata-rata Harga: Rp {{ number_format((float) $produkKulits->avg('harga'), 0, ',', '.') }}
        </div>
    @endif

    <table class="signature">
        <tr>
            <td></td>
            <td class="sign-box">
                <div>Tangerang, {{ now()->translatedFormat('d F Y') }}</div>
                <div>Mengetahui,</div>
                <div class="sign-space"></div>
                <div><strong>{{ $dicetakOleh }}</strong></div>
                <div>Administrator {{ $profil->nama_perusahaan ?? 'PT. Young Il Indonesia' }}</div>
            </td>
        </tr>
    </table>
</body>
</html>

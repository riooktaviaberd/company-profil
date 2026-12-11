<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProdukKulit;
use App\Models\ProfilPerusahaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function produk(Request $request): View
    {
        $jenisKulit = trim((string) $request->query('jenis_kulit'));
        $produkKulits = $this->getFilteredProduk($jenisKulit);
        $daftarJenis = ProdukKulit::query()
            ->select('jenis_kulit')
            ->distinct()
            ->orderBy('jenis_kulit')
            ->pluck('jenis_kulit');

        return view('admin.laporan.produk', compact('produkKulits', 'daftarJenis', 'jenisKulit'));
    }

    public function produkPdf(Request $request): Response
    {
        $jenisKulit = trim((string) $request->query('jenis_kulit'));
        $produkKulits = $this->getFilteredProduk($jenisKulit);
        $profil = ProfilPerusahaan::current();
        $dicetakOleh = (string) $request->session()->get('admin_name', 'Administrator');
        $tanggalCetak = now()->translatedFormat('d F Y, H:i');

        $pdf = Pdf::loadView('admin.laporan.produk-pdf', [
            'produkKulits' => $produkKulits,
            'jenisKulit' => $jenisKulit,
            'profil' => $profil,
            'dicetakOleh' => $dicetakOleh,
            'tanggalCetak' => $tanggalCetak,
        ])->setPaper('a4', 'landscape');

        $filename = 'laporan-produk-kulit-' . now()->format('Y-m-d') . '.pdf';

        if ($request->boolean('download')) {
            return $pdf->download($filename);
        }

        return $pdf->stream($filename);
    }

    /**
     * @return Collection<int, ProdukKulit>
     */
    private function getFilteredProduk(string $jenisKulit): Collection
    {
        return ProdukKulit::query()
            ->when($jenisKulit !== '', fn ($q) => $q->where('jenis_kulit', $jenisKulit))
            ->orderBy('kode_produk')
            ->get();
    }
}

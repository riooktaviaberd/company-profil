<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\ProdukKulit;
use App\Models\ProfilPerusahaan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'produk' => ProdukKulit::count(),
            'artikel' => Artikel::count(),
            'artikel_published' => Artikel::published()->count(),
            'galeri' => Galeri::count(),
            'profil' => ProfilPerusahaan::count(),
        ];

        $produkTerbaru = ProdukKulit::latest('id')->take(5)->get();
        $artikelTerbaru = Artikel::latest('tanggal_publikasi')->latest('id')->take(5)->get();
        $profilAktif = ProfilPerusahaan::current();

        return view('admin.dashboard', compact('stats', 'produkTerbaru', 'artikelTerbaru', 'profilAktif'));
    }
}

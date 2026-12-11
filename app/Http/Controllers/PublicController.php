<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\ProdukKulit;
use App\Models\ProfilPerusahaan;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function beranda(): View
    {
        $profil = ProfilPerusahaan::current();
        $produkUnggulan = ProdukKulit::orderBy('kode_produk')->take(4)->get();
        $artikelTerbaru = Artikel::published()->latest('tanggal_publikasi')->take(3)->get();
        $galeriTerbaru = Galeri::latest('tanggal_kegiatan')->latest('id')->take(4)->get();

        return view('beranda', compact('profil', 'produkUnggulan', 'artikelTerbaru', 'galeriTerbaru'));
    }

    public function tentang(): View
    {
        $profil = ProfilPerusahaan::current();

        return view('tentang', compact('profil'));
    }

    public function kontak(): View
    {
        $profil = ProfilPerusahaan::current();

        return view('kontak', compact('profil'));
    }

    public function artikel(): View
    {
        $artikels = Artikel::published()
            ->latest('tanggal_publikasi')
            ->latest('id')
            ->paginate(6);

        return view('artikel.index', compact('artikels'));
    }

    public function detailArtikel(string $slug): View
    {
        $artikel = Artikel::published()->where('slug', $slug)->firstOrFail();
        $artikelLainnya = Artikel::published()
            ->where('id', '!=', $artikel->id)
            ->latest('tanggal_publikasi')
            ->take(3)
            ->get();

        return view('artikel.show', compact('artikel', 'artikelLainnya'));
    }

    public function galeri(): View
    {
        $galeris = Galeri::latest('tanggal_kegiatan')->latest('id')->paginate(9);

        return view('galeri.index', compact('galeris'));
    }
}

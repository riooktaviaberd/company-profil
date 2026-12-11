<?php

namespace App\Http\Controllers;

use App\Models\ProdukKulit;

class ProdukKulitController extends Controller
{
    public function index()
    {
        $produkKulit = ProdukKulit::orderBy('nama_produk')->get();

        return view('produk-kulit.index', compact('produkKulit'));
    }
}

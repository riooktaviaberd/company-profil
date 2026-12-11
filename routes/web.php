<?php

use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ProdukKulitController as AdminProdukKulitController;
use App\Http\Controllers\Admin\ProfilPerusahaanController as AdminProfilPerusahaanController;
use App\Http\Controllers\ProdukKulitController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/tentang-kami', [PublicController::class, 'tentang'])->name('tentang');
Route::get('/produk-kulit', [ProdukKulitController::class, 'index'])->name('produk.index');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('galeri.index');
Route::get('/artikel', [PublicController::class, 'artikel'])->name('artikel.index');
Route::get('/artikel/{slug}', [PublicController::class, 'detailArtikel'])->name('artikel.show');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');

Route::redirect('/login', '/admin/login');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::middleware('admin.auth')->group(function (): void {
        Route::redirect('/', '/admin/dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::resource('produk', AdminProdukKulitController::class)->except(['show']);
        Route::resource('artikel', AdminArtikelController::class)->except(['show']);
        Route::resource('profil', AdminProfilPerusahaanController::class)->except(['show']);
        Route::resource('galeri', AdminGaleriController::class)->except(['show']);

        Route::get('/laporan/produk', [LaporanController::class, 'produk'])->name('laporan.produk');
        Route::get('/laporan/produk/pdf', [LaporanController::class, 'produkPdf'])->name('laporan.produk.pdf');
    });
});

<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\ProdukKulit;
use App\Models\ProfilPerusahaan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_company_profile_pages_render_dynamic_content(): void
    {
        ProfilPerusahaan::create([
            'nama_perusahaan' => 'PT. Young Il Indonesia',
            'tagline' => 'Material Kulit Terbaik Nusantara',
            'deskripsi_singkat' => 'Penyedia material kulit industri.',
            'tentang_perusahaan' => 'Profil lengkap perusahaan kulit.',
            'visi' => 'Visi terbaik.',
            'misi' => 'Misi terbaik.',
            'alamat' => 'Balaraja, Tangerang',
            'email' => 'ga.admin@youngilglobal.com',
            'telepon' => '021-12345678',
            'is_active' => true,
        ]);

        ProdukKulit::create([
            'kode_produk' => 'LK001',
            'nama_produk' => 'Full Grain Leather',
            'jenis_kulit' => 'Full Grain',
            'warna' => 'Black',
            'ketebalan' => '1.4 - 1.6 mm',
            'ukuran' => 'Per lembar',
            'harga' => 250000,
            'deskripsi' => 'Kulit premium.',
            'gambar' => 'images/produk/kulit-02.jpg',
        ]);

        Artikel::create([
            'judul' => 'Edukasi Pemilihan Kulit',
            'slug' => 'edukasi-pemilihan-kulit',
            'kategori' => 'Edukasi',
            'ringkasan' => 'Ringkasan edukasi.',
            'konten' => 'Konten edukasi lengkap.',
            'penulis' => 'Administrator',
            'status' => 'published',
            'tanggal_publikasi' => '2026-10-15',
        ]);

        Artikel::create([
            'judul' => 'Artikel Draft Rahasia',
            'slug' => 'artikel-draft-rahasia',
            'kategori' => 'Internal',
            'konten' => 'Tidak boleh tampil di publik.',
            'penulis' => 'Administrator',
            'status' => 'draft',
            'tanggal_publikasi' => '2026-10-16',
        ]);

        Galeri::create([
            'judul' => 'Galeri Material Kulit',
            'kategori' => 'Material',
            'deskripsi' => 'Foto material.',
            'gambar' => 'images/produk/kulit-03.jpg',
            'tanggal_kegiatan' => '2026-10-15',
        ]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Material Kulit Terbaik Nusantara')
            ->assertSee('Full Grain Leather')
            ->assertSee('Edukasi Pemilihan Kulit');

        $this->get(route('tentang'))
            ->assertOk()
            ->assertSee('Visi terbaik.');

        $this->get(route('produk.index'))
            ->assertOk()
            ->assertSee('LK001');

        $this->get(route('galeri.index'))
            ->assertOk()
            ->assertSee('Galeri Material Kulit');

        $this->get(route('artikel.index'))
            ->assertOk()
            ->assertSee('Edukasi Pemilihan Kulit')
            ->assertDontSee('Artikel Draft Rahasia');

        $this->get(route('artikel.show', 'edukasi-pemilihan-kulit'))
            ->assertOk()
            ->assertSee('Konten edukasi lengkap.');

        $this->get(route('artikel.show', 'artikel-draft-rahasia'))
            ->assertNotFound();

        $this->get(route('kontak'))
            ->assertOk()
            ->assertSee('ga.admin@youngilglobal.com');
    }
}

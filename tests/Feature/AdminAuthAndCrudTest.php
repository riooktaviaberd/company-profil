<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\ProdukKulit;
use App\Models\ProfilPerusahaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAuthAndCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@youngilglobal.com',
            'password' => Hash::make('admin123'),
        ]);
    }

    public function test_admin_routes_require_authentication_middleware(): void
    {
        $protectedUrls = [
            '/admin/dashboard',
            '/admin/produk',
            '/admin/artikel',
            '/admin/profil',
            '/admin/galeri',
            '/admin/laporan/produk',
            '/admin/laporan/produk/pdf',
        ];

        foreach ($protectedUrls as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
    }

    public function test_manual_login_and_logout_with_session_and_hashed_password(): void
    {
        $this->get(route('admin.login'))->assertOk();

        // Wrong password fails
        $this->post(route('admin.login.process'), [
            'email' => 'admin@youngilglobal.com',
            'password' => 'salah-password',
        ])->assertSessionHasErrors('email');

        // Correct password logs in via session
        $response = $this->post(route('admin.login.process'), [
            'email' => 'admin@youngilglobal.com',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertEquals($this->admin->id, session('admin_id'));
        $this->assertTrue(Hash::check('admin123', $this->admin->password));

        // Authenticated dashboard access
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Administrator');

        // Logout clears session
        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertNull(session('admin_id'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_crud_produk_kulit_with_validation_and_file_upload(): void
    {
        Storage::fake('public');

        $session = $this->adminSession();

        // Validation error on empty input
        $this->withSession($session)
            ->post(route('admin.produk.store'), [])
            ->assertSessionHasErrors(['nama_produk', 'kode_produk', 'jenis_kulit', 'warna', 'ketebalan', 'ukuran', 'harga', 'deskripsi', 'gambar']);

        // Create with image upload
        $image = UploadedFile::fake()->image('kulit-baru.jpg', 400, 300);

        $this->withSession($session)
            ->post(route('admin.produk.store'), [
                'kode_produk' => 'LK099',
                'nama_produk' => 'Aniline Leather',
                'jenis_kulit' => 'Aniline',
                'warna' => 'Cognac',
                'ketebalan' => '1.4 mm',
                'ukuran' => 'Per lembar',
                'harga' => 310000,
                'deskripsi' => 'Kulit premium finishing alami.',
                'gambar' => $image,
            ])
            ->assertRedirect(route('admin.produk.index'));

        $produk = ProdukKulit::where('kode_produk', 'LK099')->firstOrFail();
        Storage::disk('public')->assertExists($produk->gambar);

        // Read
        $this->withSession($session)
            ->get(route('admin.produk.index'))
            ->assertOk()
            ->assertSee('Aniline Leather');

        // Update with replacement image
        $oldImage = $produk->gambar;
        $newImage = UploadedFile::fake()->image('kulit-updated.png', 400, 300);

        $this->withSession($session)
            ->put(route('admin.produk.update', $produk), [
                'kode_produk' => 'LK099',
                'nama_produk' => 'Aniline Leather Pro',
                'jenis_kulit' => 'Aniline',
                'warna' => 'Dark Brown',
                'ketebalan' => '1.6 mm',
                'ukuran' => 'Per lembar',
                'harga' => 350000,
                'deskripsi' => 'Kulit premium versi terbaru.',
                'gambar' => $newImage,
            ])
            ->assertRedirect(route('admin.produk.index'));

        $produk->refresh();
        $this->assertEquals('Aniline Leather Pro', $produk->nama_produk);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($produk->gambar);

        // Delete
        $currentImage = $produk->gambar;
        $this->withSession($session)
            ->delete(route('admin.produk.destroy', $produk))
            ->assertRedirect(route('admin.produk.index'));

        $this->assertDatabaseMissing('produk_kulits', ['id' => $produk->id]);
        Storage::disk('public')->assertMissing($currentImage);
    }

    public function test_crud_artikel_profil_and_galeri(): void
    {
        Storage::fake('public');
        $session = $this->adminSession();

        // Artikel CRUD
        $this->withSession($session)
            ->post(route('admin.artikel.store'), [
                'judul' => 'Berita Pabrik Kulit Terbaru',
                'kategori' => 'Berita Perusahaan',
                'ringkasan' => 'Ringkasan berita.',
                'konten' => 'Konten lengkap artikel perusahaan.',
                'penulis' => 'Administrator',
                'status' => 'published',
                'tanggal_publikasi' => '2026-10-20',
                'gambar' => UploadedFile::fake()->image('artikel.jpg'),
            ])
            ->assertRedirect(route('admin.artikel.index'));

        $artikel = Artikel::firstOrFail();
        Storage::disk('public')->assertExists($artikel->gambar);

        $this->withSession($session)
            ->put(route('admin.artikel.update', $artikel), [
                'judul' => 'Berita Pabrik Kulit Diperbarui',
                'kategori' => 'Industri',
                'ringkasan' => 'Ringkasan baru.',
                'konten' => 'Konten diperbarui.',
                'penulis' => 'Administrator',
                'status' => 'draft',
                'tanggal_publikasi' => '2026-10-21',
            ])
            ->assertRedirect(route('admin.artikel.index'));

        $this->assertEquals('draft', $artikel->fresh()->status);

        $this->withSession($session)
            ->delete(route('admin.artikel.destroy', $artikel))
            ->assertRedirect(route('admin.artikel.index'));

        $this->assertDatabaseMissing('artikels', ['id' => $artikel->id]);

        // Profil Perusahaan CRUD
        $this->withSession($session)
            ->post(route('admin.profil.store'), [
                'nama_perusahaan' => 'PT. Young Il Indonesia',
                'tagline' => 'Tagline Kulit Terbaik',
                'deskripsi_singkat' => 'Deskripsi singkat perusahaan.',
                'tentang_perusahaan' => 'Tentang perusahaan.',
                'visi' => 'Visi perusahaan.',
                'misi' => 'Misi perusahaan.',
                'alamat' => 'Balaraja, Tangerang',
                'email' => 'info@youngilglobal.com',
                'telepon' => '021-98765432',
                'is_active' => '1',
                'logo' => UploadedFile::fake()->image('logo.png'),
            ])
            ->assertRedirect(route('admin.profil.index'));

        $profil = ProfilPerusahaan::firstOrFail();
        $this->assertTrue($profil->is_active);
        Storage::disk('public')->assertExists($profil->logo);

        $this->withSession($session)
            ->put(route('admin.profil.update', $profil), [
                'nama_perusahaan' => 'PT. Young Il Global Indonesia',
                'tagline' => 'Tagline Baru',
                'deskripsi_singkat' => 'Deskripsi singkat baru.',
                'tentang_perusahaan' => 'Tentang baru.',
                'visi' => 'Visi baru.',
                'misi' => 'Misi baru.',
                'alamat' => 'Tangerang, Banten',
                'email' => 'ga.admin@youngilglobal.com',
                'telepon' => '021-12345678',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.profil.index'));

        $this->assertEquals('PT. Young Il Global Indonesia', $profil->fresh()->nama_perusahaan);

        $this->withSession($session)
            ->delete(route('admin.profil.destroy', $profil))
            ->assertRedirect(route('admin.profil.index'));

        $this->assertDatabaseMissing('profil_perusahaans', ['id' => $profil->id]);

        // Galeri CRUD
        $this->withSession($session)
            ->post(route('admin.galeri.store'), [
                'judul' => 'Proses Quality Control',
                'kategori' => 'Produksi',
                'deskripsi' => 'Pemeriksaan ketebalan kulit.',
                'tanggal_kegiatan' => '2026-10-19',
                'gambar' => UploadedFile::fake()->image('galeri.jpg'),
            ])
            ->assertRedirect(route('admin.galeri.index'));

        $galeri = Galeri::firstOrFail();
        Storage::disk('public')->assertExists($galeri->gambar);

        $this->withSession($session)
            ->put(route('admin.galeri.update', $galeri), [
                'judul' => 'Proses QC Final',
                'kategori' => 'Kualitas',
                'deskripsi' => 'QC akhir sebelum pengiriman.',
                'tanggal_kegiatan' => '2026-10-20',
            ])
            ->assertRedirect(route('admin.galeri.index'));

        $this->assertEquals('Proses QC Final', $galeri->fresh()->judul);

        $this->withSession($session)
            ->delete(route('admin.galeri.destroy', $galeri))
            ->assertRedirect(route('admin.galeri.index'));

        $this->assertDatabaseMissing('galeris', ['id' => $galeri->id]);
    }

    public function test_report_pdf_generation_with_dompdf(): void
    {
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

        $session = $this->adminSession();

        $this->withSession($session)
            ->get(route('admin.laporan.produk'))
            ->assertOk()
            ->assertSee('Full Grain Leather');

        $pdfResponse = $this->withSession($session)
            ->get(route('admin.laporan.produk.pdf'));

        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());

        $downloadResponse = $this->withSession($session)
            ->get(route('admin.laporan.produk.pdf', ['download' => 1]));

        $downloadResponse->assertOk();
        $downloadResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('attachment;', (string) $downloadResponse->headers->get('content-disposition'));
    }

    /**
     * @return array<string, mixed>
     */
    private function adminSession(): array
    {
        return [
            'admin_id' => $this->admin->id,
            'admin_name' => $this->admin->name,
            'admin_email' => $this->admin->email,
        ];
    }
}

<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $galeris = [
            [
                'judul' => 'Koleksi Top Grain Leather Core White',
                'kategori' => 'Material Kulit',
                'deskripsi' => 'Tekstur halus dan warna bersih untuk kebutuhan produksi sepatu kasual dan formal.',
                'gambar' => 'images/produk/kulit-02.jpg',
                'tanggal_kegiatan' => '2026-10-05',
            ],
            [
                'judul' => 'Finishing Matte Nubuck Black Core',
                'kategori' => 'Kualitas',
                'deskripsi' => 'Material Nubuck dengan permukaan lembut dan ketahanan serat yang terjaga.',
                'gambar' => 'images/produk/kulit-03.jpg',
                'tanggal_kegiatan' => '2026-10-08',
            ],
            [
                'judul' => 'Varian Suede Blue Navy',
                'kategori' => 'Material Kulit',
                'deskripsi' => 'Pilihan warna navy untuk industri fashion, tas, dan alas kaki modern.',
                'gambar' => 'images/produk/kulit-04.jpg',
                'tanggal_kegiatan' => '2026-10-12',
            ],
            [
                'judul' => 'Material Pull Up & Vintage Leather',
                'kategori' => 'Produksi',
                'deskripsi' => 'Karakter kulit vintage dengan perubahan gradasi warna alami saat ditekuk.',
                'gambar' => 'images/produk/kulit-06.jpg',
                'tanggal_kegiatan' => '2026-10-15',
            ],
        ];

        foreach ($galeris as $item) {
            Galeri::updateOrCreate(
                ['judul' => $item['judul']],
                $item
            );
        }
    }
}

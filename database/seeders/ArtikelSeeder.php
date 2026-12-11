<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $artikels = [
            [
                'judul' => 'Mengenal Perbedaan Full Grain dan Top Grain Leather untuk Industri Sepatu',
                'slug' => 'mengenal-perbedaan-full-grain-dan-top-grain-leather',
                'kategori' => 'Edukasi Kulit',
                'ringkasan' => 'Pemilihan jenis kulit menentukan ketahanan, kenyamanan, serta nilai estetika produk sepatu dan tas kulit.',
                'konten' => "Dalam industri manufaktur sepatu dan aksesori kulit, pemilihan grade material merupakan langkah krusial. Full Grain Leather mempertahankan seluruh lapisan serat alami terluar kulit sehingga memiliki daya tahan terbaik dan mengembangkan patina alami seiring waktu.\n\nSementara itu, Top Grain Leather melewati proses pengamplasan ringan pada permukaan untuk menghasilkan tekstur yang lebih seragam dan lentur. Kedua jenis material ini tersedia dengan standar ketebalan yang dapat disesuaikan untuk kebutuhan upper sepatu formal maupun kasual.",
                'gambar' => 'images/produk/kulit-02.jpg',
                'penulis' => 'Administrator',
                'status' => 'published',
                'tanggal_publikasi' => '2026-10-10',
            ],
            [
                'judul' => 'Standar Pemeriksaan Ketebalan dan Warna Kulit di PT. Young Il Indonesia',
                'slug' => 'standar-pemeriksaan-ketebalan-dan-warna-kulit',
                'kategori' => 'Kualitas & Produksi',
                'ringkasan' => 'Konsistensi ketebalan dan akurasi warna menjadi prioritas utama kami sebelum material dikirim ke mitra manufaktur.',
                'konten' => "Setiap lembar material kulit yang masuk ke fasilitas penyimpanan kami melewati inspeksi visual dan pengukuran ketebalan menggunakan alat ukur presisi.\n\nPemeriksaan meliputi keseragaman warna (color consistency), kelembutan tekstur permukaan (grain), serta rentang ketebalan dalam satuan milimeter agar mitra produksi sepatu, tas, dan kerajinan dapat langsung memproses bahan tanpa kendala pemotongan.",
                'gambar' => 'images/produk/kulit-05.jpg',
                'penulis' => 'Administrator',
                'status' => 'published',
                'tanggal_publikasi' => '2026-10-14',
            ],
            [
                'judul' => 'Keunggulan Vegetable Tanned Leather untuk Produk Kerajinan Ramah Lingkungan',
                'slug' => 'keunggulan-vegetable-tanned-leather',
                'kategori' => 'Industri Kulit',
                'ringkasan' => 'Penyamakan nabati menghasilkan karakter kulit yang kokoh, alami, dan diminati oleh pengrajin produk premium.',
                'konten' => "Vegetable Tanned Leather disamak menggunakan tanin alami dari ekstrak tumbuh-tumbuhan. Proses tradisional ini menghasilkan material yang kuat, beraroma khas kulit alami, serta sangat ideal untuk pembuatan ikat pinggang, dompet, tas klasik, dan sol sepatu.\n\nSeiring pemakaian, warna alami kulit penyamakan nabati akan semakin matang dan unik mengikuti pola penggunaan pemiliknya.",
                'gambar' => 'images/produk/kulit-10.jpg',
                'penulis' => 'Administrator',
                'status' => 'published',
                'tanggal_publikasi' => '2026-10-18',
            ],
        ];

        foreach ($artikels as $item) {
            Artikel::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}

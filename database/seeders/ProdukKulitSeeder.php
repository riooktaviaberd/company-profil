<?php

namespace Database\Seeders;

use App\Models\ProdukKulit;
use Illuminate\Database\Seeder;

class ProdukKulitSeeder extends Seeder
{
    public function run(): void
    {
        $produk = [
            [
                'nama_produk' => 'Full Grain Leather',
                'kode_produk' => 'LK001',
                'jenis_kulit' => 'Full Grain',
                'warna' => 'black',
                'ketebalan' => '1.4 - 1.6 mm',
                'ukuran' => 'Per lembar',
                'harga' => 250000,
                'deskripsi' => 'Kulit premium dengan tekstur alami.',
                'gambar' => 'images/produk/kulit-01.jpg',
            ],
            [
                'nama_produk' => 'Top Grain Leather',
                'kode_produk' => 'LK002',
                'jenis_kulit' => 'Top Grain',
                'warna' => 'core white',
                'ketebalan' => '1.2 - 1.4 mm',
                'ukuran' => 'Per lembar',
                'harga' => 220000,
                'deskripsi' => 'Kulit halus untuk sepatu formal dan kasual.',
                'gambar' => 'images/produk/kulit-02.jpg',
            ],
            [
                'nama_produk' => 'Nubuck Leather',
                'kode_produk' => 'LK003',
                'jenis_kulit' => 'Nubuck',
                'warna' => 'black core',
                'ketebalan' => '1.4 - 1.6 mm',
                'ukuran' => 'Per lembar',
                'harga' => 230000,
                'deskripsi' => 'Kulit bertekstur lembut dengan tampilan matte.',
                'gambar' => 'images/produk/kulit-03.jpg',
            ],
            [
                'nama_produk' => 'Suede Leather',
                'kode_produk' => 'LK004',
                'jenis_kulit' => 'Suede',
                'warna' => 'blue navy',
                'ketebalan' => '1.2 - 1.5 mm',
                'ukuran' => 'Per lembar',
                'harga' => 190000,
                'deskripsi' => 'Kulit lembut untuk sepatu kasual.',
                'gambar' => 'images/produk/kulit-04.jpg',
            ],
            [
                'nama_produk' => 'Crazy Horse Leather',
                'kode_produk' => 'LK005',
                'jenis_kulit' => 'Crazy Horse',
                'warna' => 'core gray',
                'ketebalan' => '1.6 - 1.8 mm',
                'ukuran' => 'Per lembar',
                'harga' => 270000,
                'deskripsi' => 'Kulit bergaya vintage untuk sepatu klasik.',
                'gambar' => 'images/produk/kulit-05.jpg',
            ],
            [
                'nama_produk' => 'Pull Up Leather',
                'kode_produk' => 'LK006',
                'jenis_kulit' => 'Pull Up',
                'warna' => 'red',
                'ketebalan' => '1.4 - 1.7 mm',
                'ukuran' => 'Per lembar',
                'harga' => 260000,
                'deskripsi' => 'Kulit dengan efek perubahan warna yang khas.',
                'gambar' => 'images/produk/kulit-06.jpg',
            ],
            [
                'nama_produk' => 'Patent Leather',
                'kode_produk' => 'LK007',
                'jenis_kulit' => 'Patent',
                'warna' => 'Hitam Mengilap',
                'ketebalan' => '1.0 - 1.2 mm',
                'ukuran' => 'Per lembar',
                'harga' => 240000,
                'deskripsi' => 'Kulit mengilap untuk sepatu formal.',
                'gambar' => 'images/produk/kulit-07.jpg',
            ],
            [
                'nama_produk' => 'Embossed Leather',
                'kode_produk' => 'LK008',
                'jenis_kulit' => 'Embossed',
                'warna' => 'white',
                'ketebalan' => '1.2 - 1.5 mm',
                'ukuran' => 'Per lembar',
                'harga' => 210000,
                'deskripsi' => 'Kulit dengan motif timbul yang menarik.',
                'gambar' => 'images/produk/kulit-08.jpg',
            ],
            [
                'nama_produk' => 'Split Leather',
                'kode_produk' => 'LK009',
                'jenis_kulit' => 'cream',
                'warna' => 'Natural',
                'ketebalan' => '1.3 - 1.6 mm',
                'ukuran' => 'Per lembar',
                'harga' => 150000,
                'deskripsi' => 'Kulit untuk berbagai kebutuhan produksi sepatu.',
                'gambar' => 'images/produk/kulit-09.jpg',
            ],
            [
                'nama_produk' => 'Vegetable Tanned Leather',
                'kode_produk' => 'LK010',
                'jenis_kulit' => 'Vegetable Tanned',
                'warna' => 'core white',
                'ketebalan' => '1.5 - 1.8 mm',
                'ukuran' => 'Per lembar',
                'harga' => 280000,
                'deskripsi' => 'Kulit yang disamak menggunakan bahan nabati.',
                'gambar' => 'images/produk/kulit-10.jpg',
            ],
        ];

        foreach ($produk as $item) {
            ProdukKulit::updateOrCreate(
                ['kode_produk' => $item['kode_produk']],
                $item
            );
        }
    }
}
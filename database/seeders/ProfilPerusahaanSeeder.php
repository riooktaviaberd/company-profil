<?php

namespace Database\Seeders;

use App\Models\ProfilPerusahaan;
use Illuminate\Database\Seeder;

class ProfilPerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        ProfilPerusahaan::updateOrCreate(
            ['email' => 'ga.admin@youngilglobal.com'],
            [
                'nama_perusahaan' => 'PT. Young Il Indonesia',
                'tagline' => 'Material Kulit yang Berkualitas untuk Kulit Terbaik',
                'deskripsi_singkat' => 'Menyediakan berbagai jenis material kulit pilihan untuk kebutuhan industri sepatu, tas, aksesori, dan produk kerajinan dengan mengutamakan kualitas serta konsistensi.',
                'tentang_perusahaan' => "PT. Young Il Indonesia merupakan perusahaan yang berfokus pada penyediaan material kulit untuk berbagai kebutuhan produksi, khususnya sepatu, tas, dan aksesori.\n\nKami memahami bahwa setiap material memiliki karakter yang berbeda. Oleh karena itu, informasi produk disajikan secara jelas agar pelanggan dapat mengenali jenis kulit, warna, ketebalan, ukuran, dan harga sebelum menentukan pilihan.",
                'visi' => 'Menjadi penyedia material kulit yang mengutamakan kualitas dan kepercayaan pada pelanggan.',
                'misi' => 'Menyediakan informasi produk yang jelas serta mendukung kebutuhan industri kreatif dan manufaktur.',
                'alamat' => 'Sukamurni, Kec. Balaraja, Kabupaten Tangerang, Banten 15610',
                'telepon' => '021-12345678',
                'logo' => null,
                'is_active' => true,
            ]
        );
    }
}

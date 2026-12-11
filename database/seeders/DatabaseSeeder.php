<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProfilPerusahaanSeeder::class,
            ProdukKulitSeeder::class,
            ArtikelSeeder::class,
            GaleriSeeder::class,
        ]);
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HandlesPublicImage;
use Illuminate\Database\Eloquent\Model;

class ProdukKulit extends Model
{
    use HandlesPublicImage;

    protected $fillable = [
        'nama_produk',
        'kode_produk',
        'jenis_kulit',
        'warna',
        'ketebalan',
        'ukuran',
        'harga',
        'deskripsi',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->gambar);
    }
}

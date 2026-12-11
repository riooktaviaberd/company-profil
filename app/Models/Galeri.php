<?php

namespace App\Models;

use App\Models\Concerns\HandlesPublicImage;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HandlesPublicImage;

    protected $fillable = [
        'judul',
        'kategori',
        'deskripsi',
        'gambar',
        'tanggal_kegiatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
        ];
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->gambar);
    }
}

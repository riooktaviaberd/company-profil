<?php

namespace App\Models;

use App\Models\Concerns\HandlesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use HandlesPublicImage;

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'konten',
        'gambar',
        'penulis',
        'status',
        'tanggal_publikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_publikasi' => 'date',
        ];
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->gambar);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }
}

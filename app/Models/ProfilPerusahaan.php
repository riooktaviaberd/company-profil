<?php

namespace App\Models;

use App\Models\Concerns\HandlesPublicImage;
use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    use HandlesPublicImage;

    protected $fillable = [
        'nama_perusahaan',
        'tagline',
        'deskripsi_singkat',
        'tentang_perusahaan',
        'visi',
        'misi',
        'alamat',
        'email',
        'telepon',
        'logo',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->logo);
    }

    public static function current(): ?self
    {
        return static::where('is_active', true)->latest('id')->first()
            ?? static::latest('id')->first();
    }
}

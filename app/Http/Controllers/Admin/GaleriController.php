<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(Request $request): View
    {
        $query = Galeri::query();

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('judul', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($kategori = trim((string) $request->query('kategori'))) {
            $query->where('kategori', $kategori);
        }

        $galeris = $query->latest('tanggal_kegiatan')->latest('id')->paginate(9)->withQueryString();
        $daftarKategori = Galeri::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('admin.galeri.index', compact('galeris', 'daftarKategori'));
    }

    public function create(): View
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGaleri($request, isCreate: true);
        $validated['gambar'] = $request->file('gambar')->store('galeri', 'public');

        Galeri::create($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri): View
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri): RedirectResponse
    {
        $validated = $this->validateGaleri($request, isCreate: false);

        if ($request->hasFile('gambar')) {
            $galeri->deleteStoredImage($galeri->gambar);
            $validated['gambar'] = $request->file('gambar')->store('galeri', 'public');
        } else {
            unset($validated['gambar']);
        }

        $galeri->update($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri): RedirectResponse
    {
        $galeri->deleteStoredImage($galeri->gambar);
        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGaleri(Request $request, bool $isCreate): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'gambar' => [
                $isCreate ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'judul.required' => 'Judul galeri wajib diisi.',
            'kategori.required' => 'Kategori galeri wajib diisi.',
            'tanggal_kegiatan.date' => 'Format tanggal tidak valid.',
            'gambar.required' => 'Foto galeri wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}

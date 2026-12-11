<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProdukKulit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProdukKulitController extends Controller
{
    public function index(Request $request): View
    {
        $query = ProdukKulit::query();

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('kode_produk', 'like', "%{$search}%")
                    ->orWhere('jenis_kulit', 'like', "%{$search}%")
                    ->orWhere('warna', 'like', "%{$search}%");
            });
        }

        if ($jenis = trim((string) $request->query('jenis_kulit'))) {
            $query->where('jenis_kulit', $jenis);
        }

        $produkKulits = $query->latest('id')->paginate(10)->withQueryString();
        $daftarJenis = ProdukKulit::query()
            ->select('jenis_kulit')
            ->distinct()
            ->orderBy('jenis_kulit')
            ->pluck('jenis_kulit');

        return view('admin.produk.index', compact('produkKulits', 'daftarJenis'));
    }

    public function create(): View
    {
        return view('admin.produk.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduk($request, isCreate: true);
        $validated['gambar'] = $request->file('gambar')->store('produk', 'public');

        ProdukKulit::create($validated);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Data produk kulit berhasil ditambahkan.');
    }

    public function edit(ProdukKulit $produk): View
    {
        return view('admin.produk.edit', compact('produk'));
    }

    public function update(Request $request, ProdukKulit $produk): RedirectResponse
    {
        $validated = $this->validateProduk($request, isCreate: false, produkId: $produk->id);

        if ($request->hasFile('gambar')) {
            $produk->deleteStoredImage($produk->gambar);
            $validated['gambar'] = $request->file('gambar')->store('produk', 'public');
        } else {
            unset($validated['gambar']);
        }

        $produk->update($validated);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Data produk kulit berhasil diperbarui.');
    }

    public function destroy(ProdukKulit $produk): RedirectResponse
    {
        $produk->deleteStoredImage($produk->gambar);
        $produk->delete();

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Data produk kulit berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduk(Request $request, bool $isCreate, ?int $produkId = null): array
    {
        return $request->validate([
            'nama_produk' => ['required', 'string', 'max:150'],
            'kode_produk' => [
                'required',
                'string',
                'max:50',
                Rule::unique('produk_kulits', 'kode_produk')->ignore($produkId),
            ],
            'jenis_kulit' => ['required', 'string', 'max:100'],
            'warna' => ['required', 'string', 'max:100'],
            'ketebalan' => ['required', 'string', 'max:100'],
            'ukuran' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['required', 'string'],
            'gambar' => [
                $isCreate ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.unique' => 'Kode produk sudah digunakan.',
            'jenis_kulit.required' => 'Jenis kulit wajib diisi.',
            'warna.required' => 'Warna wajib diisi.',
            'ketebalan.required' => 'Ketebalan wajib diisi.',
            'ukuran.required' => 'Ukuran wajib diisi.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',
            'deskripsi.required' => 'Deskripsi produk wajib diisi.',
            'gambar.required' => 'Gambar produk wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}

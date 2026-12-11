<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilPerusahaanController extends Controller
{
    public function index(): View
    {
        $profils = ProfilPerusahaan::latest('is_active')->latest('id')->paginate(10);

        return view('admin.profil.index', compact('profils'));
    }

    public function create(): View
    {
        return view('admin.profil.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProfil($request);
        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['is_active']) {
            ProfilPerusahaan::query()->update(['is_active' => false]);
        }

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('profil', 'public');
        }

        ProfilPerusahaan::create($validated);

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(ProfilPerusahaan $profil): View
    {
        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request, ProfilPerusahaan $profil): RedirectResponse
    {
        $validated = $this->validateProfil($request);
        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['is_active']) {
            ProfilPerusahaan::where('id', '!=', $profil->id)->update(['is_active' => false]);
        }

        if ($request->hasFile('logo')) {
            $profil->deleteStoredImage($profil->logo);
            $validated['logo'] = $request->file('logo')->store('profil', 'public');
        } else {
            unset($validated['logo']);
        }

        $profil->update($validated);

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(ProfilPerusahaan $profil): RedirectResponse
    {
        $profil->deleteStoredImage($profil->logo);
        $profil->delete();

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProfil(Request $request): array
    {
        return $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:500'],
            'tentang_perusahaan' => ['required', 'string'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
            'alamat' => ['required', 'string', 'max:500'],
            'email' => ['required', 'email', 'max:150'],
            'telepon' => ['required', 'string', 'max:50'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'tentang_perusahaan.required' => 'Deskripsi tentang perusahaan wajib diisi.',
            'visi.required' => 'Visi perusahaan wajib diisi.',
            'misi.required' => 'Misi perusahaan wajib diisi.',
            'alamat.required' => 'Alamat perusahaan wajib diisi.',
            'email.required' => 'Email perusahaan wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);
    }
}

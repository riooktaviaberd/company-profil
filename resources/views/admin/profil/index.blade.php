@extends('layouts.admin')

@section('title', 'Kelola Profil Perusahaan')
@section('page_title', 'Kelola Profil Perusahaan')
@section('page_subtitle', 'Atur informasi perusahaan, visi, misi, dan kontak yang tampil di website')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Daftar Profil Perusahaan</span>
        <a href="{{ route('admin.profil.create') }}" class="btn btn-sm btn-leather">
            + Tambah Profil
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="70">Logo</th>
                    <th>Nama Perusahaan</th>
                    <th>Email &amp; Telepon</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th class="text-center" width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($profils as $profil)
                    <tr>
                        <td>
                            @if ($profil->logo_url)
                                <img src="{{ $profil->logo_url }}" alt="{{ $profil->nama_perusahaan }}" class="rounded border object-fit-cover" style="width: 52px; height: 52px;">
                            @else
                                <span class="badge text-bg-light border">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $profil->nama_perusahaan }}</div>
                            <small class="text-muted">{{ $profil->tagline }}</small>
                        </td>
                        <td>
                            <div>{{ $profil->email }}</div>
                            <small class="text-muted">{{ $profil->telepon }}</small>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($profil->alamat, 60) }}</td>
                        <td>
                            @if ($profil->is_active)
                                <span class="badge text-bg-success">Aktif di Website</span>
                            @else
                                <span class="badge text-bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.profil.edit', $profil) }}" class="btn btn-sm btn-outline-warning">Ubah</a>
                                <form action="{{ route('admin.profil.destroy', $profil) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus profil {{ $profil->nama_perusahaan }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">Belum ada data profil perusahaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($profils->hasPages())
        <div class="card-footer bg-white">
            {{ $profils->links() }}
        </div>
    @endif
</div>
@endsection

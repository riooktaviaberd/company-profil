@extends('layouts.admin')

@section('title', 'Ubah Profil Perusahaan')
@section('page_title', 'Ubah Profil Perusahaan')
@section('page_subtitle', 'Perbarui profil: ' . $profil->nama_perusahaan)

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.profil.update', $profil) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('admin.profil._form', ['profil' => $profil])

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.profil.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-leather">Perbarui Profil</button>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')
@section('page_title', 'Tambah Foto Galeri')
@section('page_subtitle', 'Unggah dokumentasi foto baru ke galeri perusahaan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('admin.galeri._form')

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-leather">Simpan Foto</button>
            </div>
        </form>
    </div>
</div>
@endsection

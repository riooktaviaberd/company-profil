@extends('layouts.admin')

@section('title', 'Ubah Foto Galeri')
@section('page_title', 'Ubah Foto Galeri')
@section('page_subtitle', 'Perbarui data foto: ' . $galeri->judul)

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('admin.galeri._form', ['galeri' => $galeri])

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-leather">Perbarui Foto</button>
            </div>
        </form>
    </div>
</div>
@endsection

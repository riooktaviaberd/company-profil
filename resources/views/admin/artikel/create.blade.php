@extends('layouts.admin')

@section('title', 'Tambah Artikel')
@section('page_title', 'Tambah Artikel / Berita')
@section('page_subtitle', 'Buat artikel atau berita baru untuk website perusahaan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('admin.artikel._form')

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-leather">Simpan Artikel</button>
            </div>
        </form>
    </div>
</div>
@endsection

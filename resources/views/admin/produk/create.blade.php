@extends('layouts.admin')

@section('title', 'Tambah Produk Kulit')
@section('page_title', 'Tambah Produk Kulit')
@section('page_subtitle', 'Tambahkan data material kulit baru ke katalog')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('admin.produk._form')

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-leather">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
@endsection

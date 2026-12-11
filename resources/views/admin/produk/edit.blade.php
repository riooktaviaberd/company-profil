@extends('layouts.admin')

@section('title', 'Ubah Produk Kulit')
@section('page_title', 'Ubah Produk Kulit')
@section('page_subtitle', 'Perbarui informasi material kulit: ' . $produk->nama_produk)

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('admin.produk._form', ['produk' => $produk])

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-leather">Perbarui Produk</button>
            </div>
        </form>
    </div>
</div>
@endsection

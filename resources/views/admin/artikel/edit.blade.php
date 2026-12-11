@extends('layouts.admin')

@section('title', 'Ubah Artikel')
@section('page_title', 'Ubah Artikel / Berita')
@section('page_subtitle', 'Perbarui isi artikel: ' . $artikel->judul)

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.artikel.update', $artikel) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('admin.artikel._form', ['artikel' => $artikel])

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-leather">Perbarui Artikel</button>
            </div>
        </form>
    </div>
</div>
@endsection

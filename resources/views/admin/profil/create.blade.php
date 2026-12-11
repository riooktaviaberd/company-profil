@extends('layouts.admin')

@section('title', 'Tambah Profil Perusahaan')
@section('page_title', 'Tambah Profil Perusahaan')
@section('page_subtitle', 'Tambahkan data profil perusahaan baru')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.profil.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('admin.profil._form')

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.profil.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-leather">Simpan Profil</button>
            </div>
        </form>
    </div>
</div>
@endsection

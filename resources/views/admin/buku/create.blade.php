@extends('layout.admin')

@section('title', 'Tambah Buku')
@section('subtitle', 'Tambahkan buku baru ke koleksi perpustakaan')

@section('content')
    <div class="card card-round">
        <div class="card-body">
            <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('admin.buku._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan
                    </button>
                    <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
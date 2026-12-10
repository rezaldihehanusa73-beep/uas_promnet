@extends('layout.admin')

@section('title', 'Ubah Buku')
@section('subtitle', 'Perbarui data buku yang dipilih')

@section('content')
    <div class="card card-round">
        <div class="card-body">
            <form action="{{ route('admin.buku.update', $buku) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.buku._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
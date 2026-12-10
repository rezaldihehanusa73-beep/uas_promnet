@extends('layout.admin')

@section('title', 'Tambah Peminjaman')
@section('subtitle', 'Catat peminjaman buku oleh anggota')

@section('content')
    <div class="card card-round">
        <div class="card-body">
            <form action="{{ route('admin.peminjaman.store') }}" method="POST">
                @csrf

                @include('admin.peminjaman._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan
                    </button>
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
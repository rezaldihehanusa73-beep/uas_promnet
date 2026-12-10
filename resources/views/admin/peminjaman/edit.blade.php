@extends('layout.admin')

@section('title', 'Ubah Peminjaman')
@section('subtitle', 'Perbarui data peminjaman yang masih berjalan')

@section('content')
    <div class="card card-round">
        <div class="card-body">
            <form action="{{ route('admin.peminjaman.update', $peminjaman) }}" method="POST">
                @csrf
                @method('PUT')

                @include('admin.peminjaman._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
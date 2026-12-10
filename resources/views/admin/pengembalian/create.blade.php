@extends('layout.admin')

@section('title', 'Tambah Pengembalian')
@section('subtitle', 'Catat buku yang dikembalikan langsung di meja petugas')

@section('content')
    <div class="card card-round">
        <div class="card-body">
            <form action="{{ route('admin.pengembalian.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="peminjaman_id" class="form-label">Peminjaman</label>
                    <select id="peminjaman_id" name="peminjaman_id"
                        class="form-select @error('peminjaman_id') is-invalid @enderror">
                        <option value="">-- Pilih peminjaman yang belum kembali --</option>
                        @foreach ($daftarPeminjaman as $item)
                            <option value="{{ $item->id }}" @selected(old('peminjaman_id') == $item->id)>
                                {{ $item->user->name }} — {{ $item->buku->judul_buku }}
                                (batas {{ $item->batas_pengembalian->format('d-m-Y') }})
                            </option>
                        @endforeach
                    </select>
                    @error('peminjaman_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        Hanya peminjaman berstatus Dipinjam yang belum diajukan pengembaliannya.
                    </div>
                </div>

                <div class="mb-4" style="max-width: 320px;">
                    <label for="tanggal_dikembalikan" class="form-label">Tanggal Kembali</label>
                    <input type="date" id="tanggal_dikembalikan" name="tanggal_dikembalikan"
                        value="{{ old('tanggal_dikembalikan', now()->toDateString()) }}"
                        max="{{ now()->toDateString() }}"
                        class="form-control @error('tanggal_dikembalikan') is-invalid @enderror">
                    @error('tanggal_dikembalikan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan
                    </button>
                    <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

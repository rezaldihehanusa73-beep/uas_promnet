@extends('layout.admin')

@section('title', 'Ubah Pengembalian')
@section('subtitle', 'Koreksi tanggal pengembalian.')

@section('content')
    <div class="card card-round">
        <div class="card-body">
            <table class="table table-borderless mb-4" style="max-width: 560px;">
                <tr>
                    <th style="width: 170px;">Peminjam</th>
                    <td>{{ $pengembalian->peminjaman->user->name }}</td>
                </tr>
                <tr>
                    <th>Buku</th>
                    <td>{{ $pengembalian->peminjaman->buku->judul_buku }}</td>
                </tr>
                <tr>
                    <th>Tanggal pinjam</th>
                    <td>{{ $pengembalian->peminjaman->tanggal_peminjaman->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Batas kembali</th>
                    <td>{{ $pengembalian->peminjaman->batas_pengembalian->format('d-m-Y') }}</td>
                </tr>
            </table>

            <form action="{{ route('admin.pengembalian.update', $pengembalian) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4" style="max-width: 320px;">
                    <label for="tanggal_dikembalikan" class="form-label">Tanggal Kembali</label>
                    <input type="date" id="tanggal_dikembalikan" name="tanggal_dikembalikan"
                        value="{{ old('tanggal_dikembalikan', $pengembalian->tanggal_dikembalikan?->toDateString()) }}"
                        min="{{ $pengembalian->peminjaman->tanggal_peminjaman->toDateString() }}"
                        max="{{ now()->toDateString() }}"
                        class="form-control @error('tanggal_dikembalikan') is-invalid @enderror">
                    @error('tanggal_dikembalikan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

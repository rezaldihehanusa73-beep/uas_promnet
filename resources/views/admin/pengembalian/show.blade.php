@extends('layout.admin')

@section('title', 'Detail Pengembalian')
@section('subtitle', 'Informasi lengkap transaksi pengembalian buku')

@section('content')
    @php
        $peminjaman = $pengembalian->peminjaman;
        $hariTerlambat = $pengembalian->hariTerlambat();
    @endphp

    <div class="card card-round">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row gap-4">
                <img src="{{ $peminjaman->buku->cover_url }}" alt="Cover {{ $peminjaman->buku->judul_buku }}" class="rounded"
                    style="width: 130px; height: 185px; object-fit: cover;">

                <table class="table table-borderless mb-0" style="max-width: 640px;">
                    <tr>
                        <th style="width: 190px;">Peminjam</th>
                        <td>{{ $peminjaman->user->name }} <span class="op-7">({{ $peminjaman->user->email }})</span></td>
                    </tr>
                    <tr>
                        <th>Judul Buku</th>
                        <td>{{ $peminjaman->buku->judul_buku }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pinjam</th>
                        <td>{{ $peminjaman->tanggal_peminjaman->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <th>Batas Kembali</th>
                        <td>{{ $peminjaman->batas_pengembalian->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Kembali</th>
                        <td>{{ $pengembalian->tanggal_dikembalikan->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <th>Keterlambatan</th>
                        <td>
                            @if ($hariTerlambat > 0)
                                <span class="badge badge-danger">Terlambat {{ $hariTerlambat }} hari</span>
                            @else
                                <span class="badge badge-success">Tepat Waktu</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Dicatat / Diubah Oleh</th>
                        <td>{{ $pengembalian->admin?->name ?? 'Anggota (kembali mandiri)' }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat Pada</th>
                        <td>{{ $pengembalian->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>
            </div>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
@endsection
@extends('layout.admin')

@section('title', 'Detail Peminjaman')
@section('subtitle', 'Informasi lengkap transaksi peminjaman buku')

@section('content')
    @php
        $pengembalian = $peminjaman->pengembalian;
        $masihDipinjam = $peminjaman->status === 'dipinjam';
        $hariTerlambat = $peminjaman->hariTerlambat();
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
                        <th>Penulis</th>
                        <td>{{ $peminjaman->buku->penulis ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $peminjaman->buku->kategori->nama_kategori ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pinjam</th>
                        <td>{{ $peminjaman->tanggal_peminjaman?->format('d-m-Y') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Batas Kembali</th>
                        <td>{{ $peminjaman->batas_pengembalian?->format('d-m-Y') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Kembali</th>
                        <td>{{ $pengembalian?->tanggal_dikembalikan?->format('d-m-Y') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if ($masihDipinjam)
                                <span class="badge badge-primary">Dipinjam</span>
                            @else
                                <span class="badge badge-success">Dikembalikan</span>
                            @endif
                        </td>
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
                        <th>Dicatat Oleh</th>
                        <td>{{ $peminjaman->admin?->name ?? 'Anggota (pinjam mandiri)' }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat Pada</th>
                        <td>{{ $peminjaman->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>
            </div>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
@endsection

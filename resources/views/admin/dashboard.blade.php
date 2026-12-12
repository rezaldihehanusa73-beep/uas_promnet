@extends('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas Perpus Gaskeun hari ini')

@section('sapaan')
    <div class="card card-round mt-3 mb-3">
        <div class="card-body">
            <h4 class="fw-bold mb-1">Selamat Datang, Admin!</h4>
            <p class="mb-0">
                Halo, <strong>{{ Auth::user()->name }}</strong>. Selamat datang di Dashboard Perpus Gaskeun.
            </p>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-book', 'warna' => 'primary',
            'label' => 'Total Judul', 'nilai' => $totalJudul,
            'keterangan' => $totalEksemplar . ' eksemplar',
        ])
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-users', 'warna' => 'info',
            'label' => 'Total Anggota', 'nilai' => $totalAnggota,
        ])
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-hand-holding', 'warna' => 'success',
            'label' => 'Total Peminjaman', 'nilai' => $totalPeminjaman,
            'keterangan' => 'seluruh transaksi',
        ])
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-undo-alt', 'warna' => 'secondary',
            'label' => 'Total Pengembalian', 'nilai' => $totalPengembalian,
            'keterangan' => 'buku kembali',
        ])
    </div>

    <div class="row">
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-book-reader', 'warna' => 'primary',
            'label' => 'Sedang Dipinjam', 'nilai' => $sedangDipinjam,
        ])
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-exclamation-circle', 'warna' => 'danger',
            'label' => 'Terlambat', 'nilai' => $terlambat,
            'keterangan' => 'belum dikembalikan',
        ])
    </div>
@endsection
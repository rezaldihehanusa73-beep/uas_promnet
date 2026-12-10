@extends('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas Perpus Gaskeun hari ini')

{{-- Sapaan untuk admin, tampil di atas judul "Dashboard" --}}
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
    {{-- Baris 1: ringkasan data --}}
    <div class="row">
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-book', 'warna' => 'primary',
            'label' => 'Total Buku', 'nilai' => $statistik['total_judul'],
            'keterangan' => $statistik['total_eksemplar'] . ' eksemplar',
        ])
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-users', 'warna' => 'info',
            'label' => 'Total Anggota', 'nilai' => $statistik['total_anggota'],
        ])
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-hand-holding', 'warna' => 'success',
            'label' => 'Total Peminjaman', 'nilai' => $statistik['total_peminjaman'],
            'keterangan' => 'yang disetujui',
        ])
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-undo-alt', 'warna' => 'secondary',
            'label' => 'Total Pengembalian', 'nilai' => $statistik['total_pengembalian'],
            'keterangan' => 'yang diverifikasi',
        ])
    </div>

    {{-- Baris 2: kondisi yang perlu diperhatikan admin --}}
    <div class="row">
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-book-reader', 'warna' => 'primary',
            'label' => 'Sedang Dipinjam', 'nilai' => $statistik['sedang_dipinjam'],
        ])
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-exclamation-circle', 'warna' => 'danger',
            'label' => 'Terlambat', 'nilai' => $statistik['terlambat'],
            'keterangan' => 'belum dikembalikan',
        ])
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-hourglass-half', 'warna' => 'warning',
            'label' => 'Perlu Disetujui', 'nilai' => $statistik['menunggu_persetujuan'],
            'keterangan' => 'pengajuan pinjam',
        ])
        @include('admin._kartu-statistik', [
            'ikon' => 'fas fa-clipboard-check', 'warna' => 'warning',
            'label' => 'Perlu Diverifikasi', 'nilai' => $statistik['menunggu_verifikasi'],
            'keterangan' => 'pengajuan kembali',
        ])
    </div>

    {{-- Baris 3: daftar yang perlu ditindaklanjuti --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="card card-round">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="card-title">Pengajuan Peminjaman</div>
                    <a href="{{ route('admin.peminjaman.index', ['status' => 'menunggu']) }}" class="btn btn-sm btn-label-info">Lihat semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Buku</th>
                                    <th>Diajukan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarPengajuan as $item)
                                    <tr>
                                        <td>{{ $item->user->name }}</td>
                                        <td>{{ $item->buku->judul_buku }}</td>
                                        <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center op-7">Tidak ada pengajuan yang menunggu.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-round">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="card-title">Peminjaman Terlambat</div>
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-sm btn-label-info">Lihat semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Buku</th>
                                    <th>Terlambat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarTerlambat as $item)
                                    <tr>
                                        <td>{{ $item->user->name }}</td>
                                        <td>{{ $item->buku->judul_buku }}</td>
                                        <td>
                                            <span class="badge badge-danger">
                                                {{ (int) $item->batas_pengembalian->diffInDays(today()) }} hari
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center op-7">Tidak ada peminjaman yang terlambat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@extends('layout.user')

@section('title', 'Peminjaman Saya')

@section('content')
    @include('user._page-title', [
        'judul' => 'Peminjaman Saya',
        'deskripsi' => 'Status pengajuan, buku yang sedang dipinjam, dan riwayat peminjaman Anda.',
    ])

    <section class="section pt-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Buku</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Batas Kembali</th>
                                    <th>Tgl Kembali</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                    <th class="pe-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($peminjaman as $item)
                                    @php
                                        $pengembalian = $item->pengembalian;
                                        // Sedang dipinjam dan belum diajukan pengembaliannya
                                        $dipinjam = $item->status === 'dipinjam' && ! $pengembalian;

                                        // Untuk buku yang belum kembali: hitung sampai hari ini (perkiraan)
                                        $hariTerlambat = $dipinjam && $item->batas_pengembalian->lt(today())
                                            ? (int) $item->batas_pengembalian->diffInDays(today())
                                            : 0;
                                        $sisaHari = $dipinjam
                                            ? (int) today()->diffInDays($item->batas_pengembalian, false)
                                            : null;
                                    @endphp
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ $item->buku->cover_url }}" alt="Cover {{ $item->buku->judul_buku }}"
                                                    class="rounded" style="width: 44px; height: 62px; object-fit: cover;">
                                                <span class="fw-semibold">{{ $item->buku->judul_buku }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $item->tanggal_peminjaman?->format('d-m-Y') ?? '-' }}</td>
                                        <td>{{ $item->batas_pengembalian?->format('d-m-Y') ?? '-' }}</td>
                                        <td>{{ $pengembalian?->tanggal_dikembalikan?->format('d-m-Y') ?? '-' }}</td>
                                        <td>
                                            @if ($item->status === 'menunggu')
                                                <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                                            @elseif ($item->status === 'ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @elseif ($item->menungguVerifikasiPengembalian())
                                                <span class="badge bg-info text-dark">Menunggu Verifikasi</span>
                                            @elseif ($item->status === 'dipinjam')
                                                <span class="badge bg-primary">Dipinjam</span>
                                            @else
                                                <span class="badge bg-success">Dikembalikan</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->status === 'menunggu')
                                                <span class="text-muted">Menunggu persetujuan admin</span>
                                            @elseif ($item->status === 'ditolak')
                                                <span class="text-muted">Pengajuan ditolak admin</span>
                                            @elseif ($pengembalian)
                                                {{-- Sudah diajukan/diterima: keterlambatan dihitung dari tanggal pengajuan --}}
                                                @if ($pengembalian->hariTerlambat() > 0)
                                                    <span class="text-danger">Terlambat {{ $pengembalian->hariTerlambat() }} hari</span>
                                                @else
                                                    <span class="text-success">Tepat waktu</span>
                                                @endif
                                            @elseif ($hariTerlambat > 0)
                                                <span class="text-danger">Terlambat {{ $hariTerlambat }} hari</span>
                                            @elseif ($sisaHari === 0)
                                                <span class="text-warning">Hari ini batas pengembalian</span>
                                            @else
                                                <span>Sisa {{ $sisaHari }} hari</span>
                                            @endif
                                        </td>
                                        <td class="pe-4 text-center">
                                            @if ($dipinjam)
                                                <a href="{{ route('user.pengembalian.create', $item) }}" class="btn btn-sm btn-primary">
                                                    Kembalikan
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            Anda belum meminjam buku.
                                            <a href="{{ route('user.katalog-buku') }}">Lihat katalog</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $peminjaman->links() }}
            </div>
        </div>
    </section>
@endsection

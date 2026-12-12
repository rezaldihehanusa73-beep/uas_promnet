@extends('layout.user')

@section('title', 'Peminjaman Saya')

@section('content')
    @include('user._page-title', [
        'judul' => 'Peminjaman Saya',
        'deskripsi' => 'Buku yang sedang dipinjam dan riwayat peminjaman Anda.',
    ])

    <section class="section pt-4">
        <div class="container">
            @include('user._alert')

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
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ $item->buku->cover_url }}"
                                                    alt="Cover {{ $item->buku->judul_buku }}" class="rounded"
                                                    style="width: 44px; height: 62px; object-fit: cover;">
                                                <span class="fw-semibold">{{ $item->buku->judul_buku }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $item->tanggal_peminjaman?->format('d-m-Y') ?? '-' }}</td>
                                        <td>{{ $item->batas_pengembalian?->format('d-m-Y') ?? '-' }}</td>
                                        <td>{{ $item->pengembalian?->tanggal_dikembalikan->format('d-m-Y') ?? '-' }}</td>
                                        <td>
                                            @if ($item->status === 'dipinjam')
                                                <span class="badge bg-primary">Dipinjam</span>
                                            @else
                                                <span class="badge bg-success">Dikembalikan</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->hariTerlambat() > 0)
                                                <span class="text-danger">Terlambat {{ $item->hariTerlambat() }} hari</span>
                                            @elseif ($item->status === 'dikembalikan')
                                                <span class="text-success">Tepat waktu</span>
                                            @elseif ($item->sisaHari() === 0)
                                                <span class="text-warning">Hari ini batas pengembalian</span>
                                            @else
                                                <span>Sisa {{ $item->sisaHari() }} hari</span>
                                            @endif
                                        </td>
                                        <td class="pe-4 text-center">
                                            @if ($item->status === 'dipinjam')
                                                <a href="{{ route('user.pengembalian.create', $item) }}"
                                                    class="btn btn-sm btn-primary">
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

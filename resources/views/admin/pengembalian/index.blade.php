@extends('layout.admin')

@section('title', 'Pengembalian Buku')
@section('subtitle', 'Pengajuan dan riwayat pengembalian buku')

@section('content')
    @include('admin._alert')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2 mb-3">
        <form action="{{ route('admin.pengembalian.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width: 260px;"
                placeholder="Cari peminjam atau judul buku...">
            <select name="status" class="form-select" style="width: 200px;">
                <option value="">Semua status</option>
                <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu Verifikasi</option>
                <option value="diterima" @selected(request('status') === 'diterima')>Diterima</option>
            </select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i> Cari</button>
            @if (request('q') || request('status'))
                <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.pengembalian.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Pengembalian
        </a>
    </div>

    <div class="card card-round">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Batas Kembali</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengembalian as $item)
                            @php
                                $hariTerlambat = $item->hariTerlambat();
                            @endphp
                            <tr>
                                <td>{{ $pengembalian->firstItem() + $loop->index }}</td>
                                <td>{{ $item->peminjaman->user->name }}</td>
                                <td>{{ $item->peminjaman->buku->judul_buku }}</td>
                                <td class="text-nowrap">{{ $item->peminjaman->batas_pengembalian->format('d-m-Y') }}</td>
                                <td class="text-nowrap">
                                    {{ $item->tanggal_dikembalikan->format('d-m-Y') }}
                                    <div class="mt-1">
                                        @if ($hariTerlambat > 0)
                                            <span class="badge badge-danger">Terlambat {{ $hariTerlambat }} hari</span>
                                        @else
                                            <span class="badge badge-success">Tepat Waktu</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($item->status === 'menunggu')
                                        <span class="badge badge-warning">Menunggu Verifikasi</span>
                                    @else
                                        <span class="badge badge-success">Diterima</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap justify-content-center gap-2">
                                        @if ($item->status === 'menunggu')
                                            {{-- Pengajuan dari user: admin memastikan buku benar-benar sudah diterima --}}
                                            <form action="{{ route('admin.pengembalian.terima', $item) }}" method="POST"
                                                onsubmit="return confirm('Buku sudah diterima petugas? Stok buku akan bertambah 1.')">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm text-nowrap">
                                                    <i class="fas fa-check"></i> Terima
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.pengembalian.tolak', $item) }}" method="POST"
                                                onsubmit="return confirm('Tolak pengajuan ini? Buku tetap tercatat dipinjam.')">
                                                @csrf
                                                <button type="submit" class="btn btn-secondary btn-sm text-nowrap">
                                                    <i class="fas fa-times"></i> Tolak
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('admin.pengembalian.edit', $item) }}"
                                                class="btn btn-warning btn-sm text-nowrap">
                                                <i class="fas fa-pen"></i> Edit Data
                                            </a>
                                            <form action="{{ route('admin.pengembalian.destroy', $item) }}" method="POST"
                                                onsubmit="return confirm('Hapus data pengembalian ini? Buku akan dianggap belum kembali.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm text-nowrap" title="Hapus data">
                                                    <i class="fas fa-trash"></i> Hapus Data
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center op-7">
                                    {{ request('q') || request('status') ? 'Data pengembalian tidak ditemukan.' : 'Belum ada data pengembalian.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 d-flex justify-content-center">
                {{ $pengembalian->links() }}
            </div>
        </div>
    </div>
@endsection

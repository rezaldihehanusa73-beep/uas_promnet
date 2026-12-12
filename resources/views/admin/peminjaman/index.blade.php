@extends('layout.admin')

@section('title', 'Peminjaman Buku')
@section('subtitle', 'Daftar transaksi peminjaman buku')

@section('content')
    @include('admin._alert')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2 mb-3">
        <form action="{{ route('admin.peminjaman.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width: 260px;"
                placeholder="Cari peminjam atau judul buku...">
            <select name="status" class="form-select" style="width: 200px;">
                <option value="">Semua status</option>
                <option value="dipinjam" @selected(request('status') === 'dipinjam')>Dipinjam</option>
                <option value="dikembalikan" @selected(request('status') === 'dikembalikan')>Dikembalikan</option>
            </select>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i> Cari</button>
            @if (request('q') || request('status'))
                <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Peminjaman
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
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $item)
                            <tr>
                                <td>{{ $peminjaman->firstItem() + $loop->index }}</td>
                                <td>{{ $item->user->name }}</td>
                                <td>{{ $item->buku->judul_buku }}</td>
                                <td class="text-nowrap">{{ $item->tanggal_peminjaman?->format('d-m-Y') ?? '-' }}</td>
                                <td class="text-nowrap">{{ $item->batas_pengembalian?->format('d-m-Y') ?? '-' }}</td>
                                <td>
                                    @if ($item->status === 'dipinjam')
                                        <span class="badge badge-primary">Dipinjam</span>
                                    @else
                                        <span class="badge badge-success">Dikembalikan</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap justify-content-center gap-2">
                                        <a href="{{ route('admin.peminjaman.show', $item) }}"
                                            class="btn btn-info btn-sm text-nowrap">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>

                                        <a href="{{ route('admin.peminjaman.edit', $item) }}"
                                            class="btn btn-warning btn-sm text-nowrap">
                                            <i class="fas fa-pen"></i> Edit Data
                                        </a>

                                        <form action="{{ route('admin.peminjaman.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('{{ $item->status === 'dipinjam'
                                                ? 'Hapus peminjaman ini? Stok buku akan bertambah 1.'
                                                : 'Hapus peminjaman ini? Data pengembaliannya ikut terhapus.' }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm text-nowrap">
                                                <i class="fas fa-trash"></i> Hapus Data
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center op-7">
                                    {{ request('q') || request('status') ? 'Data peminjaman tidak ditemukan.' : 'Belum ada data peminjaman.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 d-flex justify-content-center">
                {{ $peminjaman->links() }}
            </div>
        </div>
    </div>
@endsection

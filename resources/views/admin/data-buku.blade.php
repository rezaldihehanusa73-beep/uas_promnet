@extends('layout.admin')

@section('title', 'Data Buku')
@section('subtitle', 'Kelola koleksi buku Perpus Gaskeun')

@section('content')
    @include('admin._alert')

    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
        <form action="{{ route('admin.buku.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                placeholder="Cari judul atau penulis...">
            <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i></button>
            @if (request('q'))
                <a href="{{ route('admin.buku.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.buku.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Buku
        </a>
    </div>

    <div class="card card-round">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Cover</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($buku as $item)
                            <tr>
                                <td>{{ $buku->firstItem() + $loop->index }}</td>
                                <td>
                                    <img src="{{ $item->cover_url }}" alt="Cover {{ $item->judul_buku }}"
                                        class="rounded" style="width: 40px; height: 56px; object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $item->judul_buku }}</div>
                                    <small class="op-7">{{ $item->penulis }} · {{ $item->tahun_terbit ?? '-' }}</small>
                                </td>
                                <td>{{ $item->kategori->nama_kategori }}</td>
                                <td>{{ $item->stok_tersedia }} / {{ $item->stok_total }}</td>
                                <td>
                                    @if ($item->stok_tersedia > 0)
                                        <span class="badge badge-success">Tersedia</span>
                                    @else
                                        <span class="badge badge-danger">Habis</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.buku.edit', $item) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-pen"></i> Edit Data
                                        </a>
                                        <form action="{{ route('admin.buku.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('Hapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                @disabled($item->peminjaman_count > 0)
                                                title="{{ $item->peminjaman_count > 0 ? 'Punya riwayat peminjaman' : 'Hapus buku' }}">
                                                <i class="fas fa-trash"></i> Hapus Data
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center op-7">
                                    {{ request('q') ? 'Buku tidak ditemukan.' : 'Belum ada data buku.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 d-flex justify-content-center">
                {{ $buku->links() }}
            </div>
        </div>
    </div>
@endsection
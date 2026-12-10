@extends('layout.user')

@section('title', 'Katalog Buku')

@section('content')
    @include('user._page-title', [
        'judul' => 'Katalog Buku',
        'deskripsi' => 'Temukan dan pinjam buku dari koleksi Perpus Gaskeun.',
    ])

    <section class="doctors section pt-4">
        <div class="container">

            {{-- Pencarian dan filter (method GET: kata kunci tampil di URL) --}}
            <form action="{{ route('user.katalog-buku') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md-6">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                        placeholder="Cari judul atau penulis...">
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select">
                        <option value="">Semua kategori</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}" @selected(request('kategori') == $item->id)>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
                    @if (request('q') || request('kategori'))
                        <a href="{{ route('user.katalog-buku') }}" class="btn btn-outline-secondary" title="Reset">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>

            <div class="row gy-4">
                @forelse ($buku as $item)
                    <div class="col-lg-3 col-md-6">
                        <div class="doctor-card h-100 d-flex flex-column">
                            <div class="doctor-image">
                                <img src="{{ $item->cover_url }}" alt="Cover {{ $item->judul_buku }}" class="img-fluid">
                            </div>
                            <div class="doctor-content d-flex flex-column flex-grow-1">
                                <h4>{{ $item->judul_buku }}</h4>
                                <p class="mb-2">{{ $item->penulis }} · {{ $item->tahun_terbit ?? '-' }}</p>
                                <div class="doctor-meta mb-3">
                                    <div class="experience">
                                        <i class="bi bi-book"></i>
                                        <span>{{ $item->kategori->nama_kategori }}</span>
                                    </div>
                                    <div class="experience">
                                        <i class="bi bi-stack"></i>
                                        <span>Stok: {{ $item->stok_tersedia }}</span>
                                    </div>
                                </div>

                                <div class="mt-auto">
                                    @if (Auth::user()?->isAdmin())
                                        <span class="btn-appointment" style="background: #adb5bd; cursor: not-allowed;">Khusus Anggota</span>
                                    @elseif ($item->stok_tersedia > 0)
                                        <a href="{{ route('user.peminjaman.create', $item) }}" class="btn-appointment">Pinjam Buku</a>
                                    @else
                                        <span class="btn-appointment" style="background: #adb5bd; cursor: not-allowed;">Stok Habis</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="mb-0">Buku tidak ditemukan.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $buku->links() }}
            </div>
        </div>
    </section>
@endsection
@extends('layout.user')

@section('title', 'Pinjam Buku')

@section('content')
    @include('user._page-title', [
        'judul' => 'Pinjam Buku',
        'deskripsi' => 'Periksa detail buku sebelum meminjam.',
    ])

    <section class="section pt-4">
        <div class="container">
            @include('user._alert')

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-4 text-center">
                                    <img src="{{ $buku->cover_url }}" alt="Cover {{ $buku->judul_buku }}"
                                        class="img-fluid rounded" style="max-height: 260px;">
                                </div>

                                <div class="col-md-8">
                                    <h4 class="fw-bold mb-1">{{ $buku->judul_buku }}</h4>
                                    <p class="text-muted mb-3">{{ $buku->penulis }} · {{ $buku->kategori->nama_kategori }}</p>

                                    <table class="table table-sm table-borderless mb-3">
                                        <tr>
                                            <th style="width: 160px;">Tanggal pinjam</th>
                                            <td>{{ today()->format('d-m-Y') }} (hari ini)</td>
                                        </tr>
                                        <tr>
                                            <th>Batas kembali</th>
                                            <td>{{ today()->addDays(config('perpustakaan.lama_pinjam'))->format('d-m-Y') }}
                                                ({{ config('perpustakaan.lama_pinjam') }} hari)</td>
                                        </tr>
                                        <tr>
                                            <th>Jumlah buku</th>
                                            <td>1 eksemplar</td>
                                        </tr>
                                        <tr>
                                            <th>Stok tersedia</th>
                                            <td>{{ $buku->stok_tersedia }}</td>
                                        </tr>
                                    </table>

                                    @if ($buku->stok_tersedia > 0)
                                        <form action="{{ route('user.peminjaman.store', $buku) }}" method="POST">
                                            @csrf

                                            <div class="form-check mb-3">
                                                <input type="checkbox" id="setuju" name="setuju" value="1"
                                                    class="form-check-input @error('setuju') is-invalid @enderror">
                                                <label for="setuju" class="form-check-label">
                                                    Saya akan mengembalikan buku paling lambat
                                                    <strong>{{ config('perpustakaan.lama_pinjam') }} hari</strong>
                                                    sejak tanggal peminjaman.
                                                </label>
                                                @error('setuju')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bi bi-bookmark-check"></i> Pinjam Buku
                                                </button>
                                                <a href="{{ route('user.katalog-buku') }}" class="btn btn-outline-secondary">Batal</a>
                                            </div>
                                        </form>
                                    @else
                                        <div class="alert alert-warning mb-0">Maaf, stok buku ini sedang habis.</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
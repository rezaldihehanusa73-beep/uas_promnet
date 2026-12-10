@extends('layout.user')

@section('title', 'Kembalikan Buku')

@section('content')
    @include('user._page-title', [
        'judul' => 'Kembalikan Buku',
        'deskripsi' => 'Ajukan pengembalian, lalu serahkan buku ke petugas untuk diverifikasi.',
    ])

    <section class="section pt-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-4 text-center">
                                    <img src="{{ $peminjaman->buku->cover_url }}" alt="Cover {{ $peminjaman->buku->judul_buku }}"
                                        class="img-fluid rounded" style="max-height: 260px;">
                                </div>

                                <div class="col-md-8">
                                    <h4 class="fw-bold mb-3">{{ $peminjaman->buku->judul_buku }}</h4>

                                    <table class="table table-sm table-borderless mb-3">
                                        <tr>
                                            <th style="width: 170px;">Tanggal pinjam</th>
                                            <td>{{ $peminjaman->tanggal_peminjaman->format('d-m-Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Batas kembali</th>
                                            <td>{{ $peminjaman->batas_pengembalian->format('d-m-Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal pengajuan</th>
                                            <td>{{ today()->format('d-m-Y') }} (hari ini)</td>
                                        </tr>
                                        <tr>
                                            <th>Keterlambatan</th>
                                            <td>
                                                @if ($hariTerlambat > 0)
                                                    <span class="text-danger fw-semibold">Terlambat {{ $hariTerlambat }} hari</span>
                                                @else
                                                    <span class="text-success fw-semibold">Tepat waktu</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>

                                    <form action="{{ route('user.pengembalian.store', $peminjaman) }}" method="POST">
                                        @csrf

                                        <div class="form-check mb-3">
                                            <input type="checkbox" id="konfirmasi" name="konfirmasi" value="1"
                                                class="form-check-input @error('konfirmasi') is-invalid @enderror">
                                            <label for="konfirmasi" class="form-check-label">
                                                Saya akan/sudah menyerahkan buku ini ke petugas perpustakaan.
                                                Pengembalian selesai setelah diverifikasi admin.
                                            </label>
                                            @error('konfirmasi')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-arrow-return-left"></i> Ajukan Pengembalian
                                            </button>
                                            <a href="{{ route('user.peminjaman.index') }}" class="btn btn-outline-secondary">Batal</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

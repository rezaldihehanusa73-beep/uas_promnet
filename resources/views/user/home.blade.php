@extends('layout.user')
@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        @auth
                            <div class="mb-4" data-aos="fade-right" data-aos-delay="200">
                                <h4 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h4>
                                <p class="mb-0">
                                    Halo, <strong>{{ Auth::user()->name }}</strong>. Selamat datang di Website Perpus Gaskeun.
                                </p>
                            </div>
                        @endauth
                        <h1 data-aos="fade-right" data-aos-delay="300">
                            Baca Buku Pilihanmu Di <span class="highlight">Perpus</span> <span
                                class="highlight">Gaskeun</span> Sekarang Juga!
                        </h1>

                        <p class="hero-description" data-aos="fade-right" data-aos-delay="400">
                            Perpus Gaskeun adalah platform peminjaman buku yang memudahkan akses terhadap berbagai bacaan
                            secara praktis dan modern. Hadir untuk membangun budaya literasi, memperluas wawasan, serta
                            mendorong semangat belajar melalui kemudahan meminjam dan membaca buku.
                        </p>

                        @guest
                            <div class="hero-actions" data-aos="fade-right" data-aos-delay="600">
                                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                                <a href="{{ route('register') }}" class="btn btn-outline">Register</a>
                            </div>
                        @endguest

                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual" data-aos="fade-left" data-aos-delay="400">
                        <div class="main-image">
                            <img src="{{ asset('assetsUser/img/perpus_logo.png') }}" alt="Logo Perpus Gaskeun">
                            <div class="background-elements">
                                <div class="element element-1"></div>
                                <div class="element element-2"></div>
                                <div class="element element-3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section><!-- /Hero Section -->

    <section id="doctors" class="doctors section">
        <div class="container section-title" data-aos="fade-up">
            <h2 class="fw-bold">Buku Terpopuler</h2>
            <p>Daftar buku yang paling banyak dipinjam oleh pengguna perpustakaan.</p>
        </div>
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
                @forelse ($bukuPopuler as $item)
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index + 1) * 100 }}">
                        <div class="doctor-card h-100 d-flex flex-column">
                            <div class="doctor-image">
                                <img src="{{ $item->cover_url }}" alt="Cover {{ $item->judul_buku }}"
                                    class="img-fluid">
                            </div>
                            <div class="doctor-content d-flex flex-column flex-grow-1">
                                <h4>{{ $item->judul_buku }}</h4>
                                <p>{{ $item->penulis }}</p>
                                <div class="doctor-meta mb-3">
                                    <div class="experience">
                                        <i class="bi bi-book"></i>
                                        <span>{{ $item->kategori->nama_kategori }}</span>
                                    </div>
                                    <div class="experience">
                                        <i class="bi bi-people"></i>
                                        <span>{{ $item->peminjaman_count }}x dipinjam</span>
                                    </div>
                                </div>

                                <div class="mt-auto">
                                    @if (Auth::user()?->isAdmin())
                                        <span class="btn-appointment"
                                            style="background: #adb5bd; cursor: not-allowed;">Khusus Anggota</span>
                                    @elseif ($item->stok_tersedia > 0)
                                        <a href="{{ route('user.peminjaman.create', $item) }}"
                                            class="btn-appointment">Pinjam Buku</a>
                                    @else
                                        <span class="btn-appointment"
                                            style="background: #adb5bd; cursor: not-allowed;">Stok Habis</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="mb-0">Belum ada data buku.</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('user.katalog-buku') }}" class="btn-appointment d-inline-block px-4">Lihat Semua
                    Buku</a>
            </div>
        </div>

    </section>
    <!-- /Featured Departments Section -->
@endsection

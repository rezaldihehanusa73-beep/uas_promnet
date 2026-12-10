<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title', 'Beranda') | Perpus Gaskeun</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{ asset('assetsUser/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assetsUser/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assetsUser/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assetsUser/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assetsUser/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assetsUser/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assetsUser/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assetsUser/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('assetsUser/css/main.css') }}" rel="stylesheet">

</head>

<body class="index-page" data-bs-spy="scroll" data-bs-target="#navmenu" data-bs-smooth-scroll="true" tabindex="0">

    <header id="header" class="header fixed-top">

        <div class="branding d-flex align-items-cente">

            <div class="container position-relative d-flex align-items-center justify-content-between">
                <a href="{{ route('user.beranda') }}" class="logo d-flex align-items-center">
                    <h1 class="sitename">Perpus <span style="color: #0d6efd;">Gaskeun</span></h1>
                </a>

                <nav id="navmenu" class="navmenu">
                    <ul>
                        <li>
                            <a href="{{ route('user.beranda') }}"
                                class="{{ request()->routeIs('user.beranda') ? 'active' : '' }}">Beranda</a>
                        </li>
                        <li>
                            <a href="{{ route('user.katalog-buku') }}"
                                class="{{ request()->routeIs('user.katalog-buku') ? 'active' : '' }}">Katalog Buku</a>
                        </li>

                        @auth
                            @if (Auth::user()->isAdmin())
                                <li><a href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                            @else
                                <li>
                                    <a href="{{ route('user.peminjaman.index') }}"
                                        class="{{ request()->routeIs('user.peminjaman.index') ? 'active' : '' }}">Peminjaman
                                        Saya</a>
                                </li>
                            @endif

                            <li class="dropdown">
                                <a href="#!"><span>{{ Auth::user()->name }}</span>
                                    <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                                <ul>
                                    <li><a href="{{ route('profile.edit') }}">Profil Saya</a></li>
                                    <li>
                                        <a href="#!"
                                            onclick="event.preventDefault(); document.getElementById('form-logout').submit();">
                                            Logout
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li><a href="{{ route('login') }}">Login</a></li>
                            <li><a href="{{ route('register') }}">Register</a></li>
                        @endauth
                    </ul>
                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>

                @auth
                    {{-- Form tersembunyi untuk logout (logout wajib POST + CSRF) --}}
                    <form id="form-logout" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endauth

            </div>

        </div>

    </header>

    <main class="main">
        @yield('content')
    </main>

    <footer id="footer" class="footer-16 footer position-relative">

        <div class="container">

            <div class="footer-main" data-aos="fade-up" data-aos-delay="100">
                <div class="row align-items-start">

                    <div class="col-lg-5">
                        <div class="brand-section">
                            <a href="index.html" class="logo d-flex align-items-center mb-4">
                                <span class="sitename">Perpus Gaskeun</span>
                            </a>
                            <p class="brand-description">Perpus Gaskeun adalah platform peminjaman buku yang memudahkan
                                siapa saja untuk mengakses berbagai bacaan secara praktis dan modern. Hadir untuk
                                meningkatkan minat baca, memperluas wawasan, dan membangun budaya literasi.</p>

                            <div class="contact-info mt-5">
                                <div class="contact-item">
                                    <i class="bi bi-geo-alt"></i>
                                    <span>DKI Jakarta</span>
                                </div>
                                <div class="contact-item">
                                    <i class="bi bi-telephone"></i>
                                    <span>0812-3456-7890</span>
                                </div>
                                <div class="contact-item">
                                    <i class="bi bi-envelope"></i>
                                    <span>perpusgaskeun@gmail.com</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="footer-nav-wrapper">
                            <div class="row">

                                <div class="col-6 col-lg-3">
                                    <div class="nav-column">
                                        <h6>Kategori</h6>
                                        <nav class="footer-nav">
                                            <a href="#!">Fiksi</a>
                                            <a href="#!">Nonfiksi</a>
                                            <a href="#!">Sejarah</a>
                                            <a href="#!">Sains</a>
                                            <a href="#!">Teknologi</a>
                                        </nav>
                                    </div>
                                </div>

                                <div class="col-6 col-lg-3">
                                    <div class="nav-column">
                                        <h6>Fitur</h6>
                                        <nav class="footer-nav">
                                            <a href="#!">Katalog Buku</a>
                                            <a href="#!">Pinjam Buku</a>
                                            <a href="#!">Kembalikan Buku</a>
                                            <a href="#!">Dashboard Admin</a>
                                            <a href="#!">Profil Pengguna</a>
                                        </nav>
                                    </div>
                                </div>

                                <div class="col-6 col-lg-3">
                                    <div class="nav-column">
                                        <h6>Perpus Gaskeun</h6>
                                        <nav class="footer-nav">
                                            <a href="#!">Tentang Kami</a>
                                            <a href="#!">FAQ</a>
                                            <a href="#!">Blog</a>
                                            <a href="#!">Kontak</a>
                                            <a href="#!">Mitra</a>
                                        </nav>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <div class="footer-bottom">
                <div class="container">
                    <div class="bottom-content" data-aos="fade-up" data-aos-delay="300">
                        <div class="row align-items-center">

                            <div class="col-lg-6">
                                <div class="copyright">
                                    <p>© <span class="sitename">Perpus Gaskeun</span>. All rights reserved.</p>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="legal-links">
                                    <a href="#!">Privacy Policy</a>
                                    <a href="#!">Terms of Service</a>
                                    <a href="#!">Cookie Policy</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#!" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assetsUser/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetsUser/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('assetsUser/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assetsUser/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assetsUser/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('assetsUser/vendor/swiper/swiper-bundle.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('assetsUser/js/main.js') }}"></script>

</body>

</html>

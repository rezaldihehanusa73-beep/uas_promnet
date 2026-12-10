<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="{{ route('admin.dashboard') }}" class="logo">
                <span class="text-white fw-bold fs-5">Perpus <span class="text-info">Gaskeun</span></span>
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Master Data</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.buku.index') }}">
                        <i class="fas fa-book"></i>
                        <p>Data Buku</p>
                    </a>
                </li>

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Transaksi</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.peminjaman.index') }}">
                        <i class="fas fa-hand-holding"></i>
                        <p>Peminjaman Buku</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.pengembalian.index') }}">
                        <i class="fas fa-undo-alt"></i>
                        <p>Pengembalian Buku</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->
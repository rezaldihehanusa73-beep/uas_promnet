<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Semua angka diambil langsung dari database (bukan angka statis)
        $statistik = [
            'total_judul'          => Buku::count(),
            'total_eksemplar'      => Buku::sum('stok_total'),
            'total_anggota'        => User::where('role', 'user')->count(),
            // Peminjaman yang pernah disetujui (sedang dipinjam + sudah dikembalikan)
            'total_peminjaman'     => Peminjaman::whereIn('status', ['dipinjam', 'dikembalikan'])->count(),
            'total_pengembalian'   => Pengembalian::where('status', 'diterima')->count(),
            'sedang_dipinjam'      => Peminjaman::where('status', 'dipinjam')->count(),
            // Lewat batas dan belum diajukan pengembaliannya
            'terlambat'            => Peminjaman::where('status', 'dipinjam')
                ->whereDate('batas_pengembalian', '<', today())
                ->whereDoesntHave('pengembalian')
                ->count(),
            // Hal yang menunggu tindakan admin
            'menunggu_persetujuan' => Peminjaman::where('status', 'menunggu')->count(),
            'menunggu_verifikasi'  => Pengembalian::where('status', 'menunggu')->count(),
        ];

        // Peminjaman yang sudah lewat batas dan bukunya belum kembali
        $daftarTerlambat = Peminjaman::with(['user', 'buku'])
            ->where('status', 'dipinjam')
            ->whereDate('batas_pengembalian', '<', today())
            ->whereDoesntHave('pengembalian')
            ->orderBy('batas_pengembalian')
            ->take(5)
            ->get();

        // Pengajuan peminjaman yang perlu disetujui/ditolak admin
        $daftarPengajuan = Peminjaman::with(['user', 'buku'])
            ->where('status', 'menunggu')
            ->oldest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('statistik', 'daftarTerlambat', 'daftarPengajuan'));
    }
}

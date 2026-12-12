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
        $totalJudul = Buku::count();
        $totalEksemplar = Buku::sum('stok_total');
        $totalAnggota = User::where('role', 'user')->count();
        $totalPeminjaman = Peminjaman::count();
        $totalPengembalian = Pengembalian::count();
        $sedangDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $terlambat = Peminjaman::where('status', 'dipinjam')
            ->whereDate('batas_pengembalian', '<', today())
            ->count();

        return view('admin.dashboard', compact(
            'totalJudul',
            'totalEksemplar',
            'totalAnggota',
            'totalPeminjaman',
            'totalPengembalian',
            'sedangDipinjam',
            'terlambat'
        ));
    }
}

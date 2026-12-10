<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        // 4 buku yang paling sering dipinjam (riwayat dikembalikan ikut dihitung)
        $bukuPopuler = Buku::with('kategori')
            ->withCount('peminjaman')              // menghasilkan kolom peminjaman_count
            ->orderByDesc('peminjaman_count')
            ->orderBy('judul_buku')                // urutan cadangan jika jumlahnya sama
            ->take(4)
            ->get();

        return view('user.home', compact('bukuPopuler'));
    }

    public function katalogBuku(Request $request)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        $buku = Buku::with('kategori')
            // Pencarian berdasarkan judul atau penulis
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('judul_buku', 'like', "%{$cari}%")
                        ->orWhere('penulis', 'like', "%{$cari}%");
                });
            })
            // Filter berdasarkan kategori
            ->when($request->kategori, fn ($query, $kategoriId) => $query->where('kategori_id', $kategoriId))
            ->orderBy('judul_buku')
            ->paginate(8)
            ->withQueryString();

        return view('user.buku.katalog', compact('buku', 'kategori'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        $bukuPopuler = Buku::with('kategori')
            ->withCount('peminjaman')
            ->orderByDesc('peminjaman_count')
            ->orderBy('judul_buku')
            ->take(4)
            ->get();

        return view('user.home', compact('bukuPopuler'));
    }

    public function katalogBuku(Request $request)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        $buku = Buku::with('kategori')
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->where('judul_buku', 'like', "%{$cari}%")
                        ->orWhere('penulis', 'like', "%{$cari}%");
                });
            })
            ->when($request->kategori, fn($query, $kategoriId) => $query->where('kategori_id', $kategoriId))
            ->orderBy('judul_buku')
            ->paginate(8)
            ->withQueryString();

        return view('user.buku.katalog', compact('buku', 'kategori'));
    }
}

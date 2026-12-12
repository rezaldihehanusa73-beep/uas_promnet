<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $peminjaman = $user->peminjaman()
            ->with(['buku', 'pengembalian.peminjaman'])
            ->latest()
            ->paginate(10);

        return view('user.peminjaman.index', compact('peminjaman'));
    }

    public function create(Buku $buku)
    {
        return view('user.peminjaman.create', compact('buku'));
    }

    public function store(Request $request, Buku $buku)
    {
        $request->validate([
            'setuju' => 'accepted',
        ], [
            'accepted' => 'Anda harus menyetujui ketentuan peminjaman.',
        ]);

        if ($buku->stok_tersedia < 1) {
            return back()->with('error', 'Maaf, stok buku "' . $buku->judul_buku . '" sedang habis.');
        }

        $masihDipinjam = Peminjaman::where('user_id', Auth::id())
            ->where('buku_id', $buku->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($masihDipinjam) {
            return back()->with('error', 'Anda sedang meminjam buku ini.');
        }

        Peminjaman::create([
            'user_id'            => Auth::id(),
            'buku_id'            => $buku->id,
            'tanggal_peminjaman' => today(),
            'batas_pengembalian' => today()->addDays(config('perpustakaan.lama_pinjam')),
            'status'             => 'dipinjam',
        ]);

        $buku->kurangiStok();

        return redirect()->route('user.peminjaman.index')
            ->with('success', 'Buku "' . $buku->judul_buku . '" berhasil dipinjam.');
    }
}

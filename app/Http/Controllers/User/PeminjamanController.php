<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    // Halaman "Peminjaman Saya": hanya data milik user yang login
    public function index()
    {
        $peminjaman = Peminjaman::with(['buku', 'pengembalian'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.peminjaman.index', compact('peminjaman'));
    }

    // Form pengajuan peminjaman satu buku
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

        $userId = Auth::id();

        DB::transaction(function () use ($buku, $userId) {
            $buku = Buku::lockForUpdate()->findOrFail($buku->id);

            // Stok belum dikurangi di sini (baru dikurangi saat admin menyetujui),
            // tetapi pengajuan untuk buku yang stoknya habis tidak diterima.
            if ($buku->stok_tersedia < 1) {
                throw ValidationException::withMessages([
                    'setuju' => 'Maaf, stok buku "' . $buku->judul_buku . '" sedang habis.',
                ]);
            }

            // Satu user tidak boleh mengajukan/meminjam judul yang sama dua kali sekaligus
            $masihAktif = Peminjaman::where('user_id', $userId)
                ->where('buku_id', $buku->id)
                ->whereIn('status', ['menunggu', 'dipinjam'])
                ->exists();

            if ($masihAktif) {
                throw ValidationException::withMessages([
                    'setuju' => 'Anda sudah mengajukan atau sedang meminjam buku ini.',
                ]);
            }

            // Tanggal pinjam dan batas kembali baru diisi saat admin menyetujui
            Peminjaman::create([
                'user_id' => $userId,
                'buku_id' => $buku->id,
                'status'  => 'menunggu',
            ]);
        });

        return redirect()->route('user.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman "' . $buku->judul_buku . '" terkirim dan menunggu persetujuan admin.');
    }
}

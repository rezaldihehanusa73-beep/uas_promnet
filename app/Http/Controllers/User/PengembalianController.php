<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengembalianController extends Controller
{
    public function create(Peminjaman $peminjaman)
    {
        $this->pastikanPeminjamanMilikUser($peminjaman);

        if ($peminjaman->status !== 'dipinjam') {
            return redirect()->route('user.peminjaman.index')
                ->with('error', 'Buku ini sudah dikembalikan.');
        }

        $hariTerlambat = $peminjaman->hariTerlambat();

        return view('user.pengembalian.create', compact('peminjaman', 'hariTerlambat'));
    }

    public function store(Request $request, Peminjaman $peminjaman)
    {
        $this->pastikanPeminjamanMilikUser($peminjaman);

        $request->validate([
            'konfirmasi' => 'accepted',
        ], [
            'accepted' => 'Centang konfirmasi bahwa buku sudah Anda serahkan ke petugas.',
        ]);

        if ($peminjaman->status !== 'dipinjam') {
            return redirect()->route('user.peminjaman.index')
                ->with('error', 'Buku ini sudah dikembalikan.');
        }

        $pengembalian = Pengembalian::create([
            'peminjaman_id'        => $peminjaman->id,
            'tanggal_dikembalikan' => today(),
        ]);

        $peminjaman->update(['status' => 'dikembalikan']);
        $peminjaman->buku->tambahStok();

        $pesan = 'Buku berhasil dikembalikan.';
        $hariTerlambat = $pengembalian->hariTerlambat();

        if ($hariTerlambat > 0) {
            $pesan .= ' Pengembalian ini terlambat ' . $hariTerlambat . ' hari.';
        }

        return redirect()->route('user.peminjaman.index')->with('success', $pesan);
    }

    private function pastikanPeminjamanMilikUser(Peminjaman $peminjaman): void
    {
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403, 'Ini bukan peminjaman Anda.');
        }
    }
}

<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    // Form pengembalian satu peminjaman
    public function create(Peminjaman $peminjaman)
    {
        $this->pastikanMilikSendiri($peminjaman);

        if ($peminjaman->status !== 'dipinjam' || $peminjaman->pengembalian()->exists()) {
            return redirect()->route('user.peminjaman.index')
                ->with('error', 'Buku ini sudah dikembalikan atau sedang menunggu verifikasi admin.');
        }

        // Perkiraan keterlambatan jika dikembalikan hari ini
        $batas = $peminjaman->batas_pengembalian;
        $hariTerlambat = $batas->lt(today()) ? (int) $batas->diffInDays(today()) : 0;

        return view('user.pengembalian.create', compact('peminjaman', 'hariTerlambat'));
    }

    public function store(Request $request, Peminjaman $peminjaman)
    {
        $this->pastikanMilikSendiri($peminjaman);

        $request->validate([
            'konfirmasi' => 'accepted',
        ], [
            'accepted' => 'Centang konfirmasi bahwa buku sudah Anda serahkan ke petugas.',
        ]);

        $pengembalian = DB::transaction(function () use ($peminjaman) {
            // Kunci baris peminjaman agar tombol yang diklik dua kali tidak tercatat dua kali
            $peminjaman = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);

            // Tidak bisa mengajukan jika buku sudah kembali atau pengajuannya sudah ada
            if ($peminjaman->status !== 'dipinjam' || $peminjaman->pengembalian()->exists()) {
                return null;
            }

            // Status peminjaman dan stok BELUM berubah: keduanya baru diubah
            // saat admin memverifikasi bahwa buku sudah diterima petugas.
            return Pengembalian::create([
                'peminjaman_id'        => $peminjaman->id,
                'tanggal_dikembalikan' => today(), // tanggal pengajuan = tanggal untuk menghitung keterlambatan
                'status'               => 'menunggu',
            ]);
        });

        if (! $pengembalian) {
            return redirect()->route('user.peminjaman.index')
                ->with('error', 'Buku ini sudah dikembalikan atau sedang menunggu verifikasi admin.');
        }

        // Keterlambatan dihitung dari tanggal pengajuan dibanding batas pengembalian
        $hariTerlambat = $pengembalian->hariTerlambat();
        $pesan = 'Pengajuan pengembalian terkirim dan menunggu verifikasi admin.';
        if ($hariTerlambat > 0) {
            $pesan .= ' Pengembalian ini tercatat terlambat ' . $hariTerlambat . ' hari.';
        }

        return redirect()->route('user.peminjaman.index')
            ->with($hariTerlambat > 0 ? 'error' : 'success', $pesan);
    }

    // User hanya boleh mengembalikan buku yang ia pinjam sendiri
    private function pastikanMilikSendiri(Peminjaman $peminjaman): void
    {
        abort_if($peminjaman->user_id !== Auth::user()?->getAuthIdentifier(), 403, 'Ini bukan peminjaman Anda.');
    }
}

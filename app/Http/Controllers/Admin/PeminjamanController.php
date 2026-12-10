<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with(['user', 'buku', 'pengembalian'])
            // Pencarian: nama peminjam atau judul buku.
            // Keduanya ada di tabel lain (users dan buku), jadi memakai whereHas.
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->whereHas('user', fn($user) => $user->where('name', 'like', "%{$cari}%"))
                        ->orWhereHas('buku', fn($buku) => $buku->where('judul_buku', 'like', "%{$cari}%"));
                });
            })
            // Filter status: menunggu / dipinjam / ditolak / dikembalikan
            ->when($request->status, fn($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();   // agar ?q= dan ?status= tetap terbawa saat pindah halaman

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $peminjaman = new Peminjaman();
        $anggota = $this->daftarAnggota();
        $buku = $this->daftarBuku();

        return view('admin.peminjaman.create', compact('peminjaman', 'anggota', 'buku'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        // Simpan peminjaman dan kurangi stok sebagai satu kesatuan:
        // jika salah satu gagal, keduanya dibatalkan.
        DB::transaction(function () use ($data) {
            // lockForUpdate mengunci baris buku selama transaksi,
            // agar dua peminjaman bersamaan tidak mengambil stok terakhir yang sama.
            $buku = Buku::lockForUpdate()->findOrFail($data['buku_id']);
            $this->pastikanStokAda($buku);

            $tanggalPinjam = Carbon::parse($data['tanggal_pinjam']);

            Peminjaman::create([
                'user_id'             => $data['user_id'],
                'buku_id'             => $buku->id,
                'admin_id'            => Auth::id(), // admin yang mencatat
                'tanggal_peminjaman'  => $tanggalPinjam,
                'batas_pengembalian'  => $tanggalPinjam->copy()->addDays(config('perpustakaan.lama_pinjam')),
                'status'              => 'dipinjam',
            ]);

            $buku->decrement('stok_tersedia');
        });

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function edit(Peminjaman $peminjaman)
    {
        if (! $this->bisaDiubah($peminjaman)) {
            return $this->tolak('Hanya peminjaman berstatus Dipinjam (belum diajukan pengembalian) yang dapat diubah.');
        }

        $anggota = $this->daftarAnggota();
        // Buku yang sedang dipinjam tetap ditampilkan walaupun stoknya 0
        $buku = $this->daftarBuku($peminjaman->buku_id);

        return view('admin.peminjaman.edit', compact('peminjaman', 'anggota', 'buku'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        if (! $this->bisaDiubah($peminjaman)) {
            return $this->tolak('Hanya peminjaman berstatus Dipinjam (belum diajukan pengembalian) yang dapat diubah.');
        }

        $data = $this->validasi($request);

        DB::transaction(function () use ($data, $peminjaman) {
            // Jika buku diganti: stok buku lama dikembalikan, stok buku baru dikurangi
            if ($data['buku_id'] != $peminjaman->buku_id) {
                $bukuLama = Buku::lockForUpdate()->findOrFail($peminjaman->buku_id);
                $bukuBaru = Buku::lockForUpdate()->findOrFail($data['buku_id']);

                $this->pastikanStokAda($bukuBaru);

                $bukuLama->increment('stok_tersedia');
                $bukuBaru->decrement('stok_tersedia');
            }

            $tanggalPinjam = Carbon::parse($data['tanggal_pinjam']);

            $peminjaman->update([
                'user_id'             => $data['user_id'],
                'buku_id'             => $data['buku_id'],
                'tanggal_peminjaman'  => $tanggalPinjam,
                'batas_pengembalian'  => $tanggalPinjam->copy()->addDays(config('perpustakaan.lama_pinjam')),
            ]);
        });

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        // Peminjaman yang sudah dikembalikan atau sedang diajukan pengembaliannya
        // sudah terhubung ke data pengembalian, jadi tidak boleh dihapus.
        if ($peminjaman->status === 'dikembalikan' || $peminjaman->pengembalian()->exists()) {
            return $this->tolak('Peminjaman yang sudah/sedang dikembalikan tidak dapat dihapus.');
        }

        DB::transaction(function () use ($peminjaman) {
            // Hanya peminjaman yang sudah disetujui (dipinjam) yang pernah mengurangi stok.
            // Pengajuan "menunggu" dan "ditolak" belum mengurangi stok, jadi cukup dihapus.
            if ($peminjaman->status === 'dipinjam') {
                Buku::lockForUpdate()->findOrFail($peminjaman->buku_id)->increment('stok_tersedia');
            }

            $peminjaman->delete();
        });

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    /**
     * Admin menyetujui pengajuan peminjaman dari user.
     * Stok baru berkurang di sini, dan masa pinjam dihitung sejak tanggal disetujui.
     */
    public function setujui(Peminjaman $peminjaman)
    {
        $hasil = DB::transaction(function () use ($peminjaman) {
            // Kunci baris peminjaman dan buku agar tidak disetujui dua kali
            // dan stok terakhir tidak diberikan ke dua orang sekaligus.
            $peminjaman = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);

            if ($peminjaman->status !== 'menunggu') {
                return 'Pengajuan ini sudah diproses sebelumnya.';
            }

            $buku = Buku::lockForUpdate()->findOrFail($peminjaman->buku_id);

            if ($buku->stok_tersedia < 1) {
                return 'Stok buku "' . $buku->judul_buku . '" sedang habis. Tolak pengajuan atau tunggu buku dikembalikan.';
            }

            $peminjaman->update([
                'status'             => 'dipinjam',
                'admin_id'           => Auth::id(), // admin yang menyetujui
                'tanggal_peminjaman' => today(),
                'batas_pengembalian' => today()->addDays(config('perpustakaan.lama_pinjam')),
            ]);

            $buku->decrement('stok_tersedia');

            return true;
        });

        if ($hasil !== true) {
            return $this->tolak($hasil);
        }

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman disetujui. Stok buku berkurang 1.');
    }

    /**
     * Admin menolak pengajuan peminjaman. Data tetap disimpan sebagai riwayat.
     */
    public function tolakPengajuan(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return $this->tolak('Pengajuan ini sudah diproses sebelumnya.');
        }

        $peminjaman->update([
            'status'   => 'ditolak',
            'admin_id' => Auth::id(),
        ]);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman ditolak.');
    }

    // Edit hanya untuk peminjaman yang sedang berjalan dan belum diajukan pengembaliannya
    private function bisaDiubah(Peminjaman $peminjaman): bool
    {
        return $peminjaman->status === 'dipinjam' && ! $peminjaman->pengembalian()->exists();
    }

    /**
     * Aturan validasi yang dipakai bersama oleh store() dan update().
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'user_id'        => ['required', Rule::exists('users', 'id')->where('role', 'user')],
            'buku_id'        => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date|before_or_equal:today',
        ], [
            'required'        => ':attribute wajib diisi.',
            'exists'          => ':attribute tidak valid.',
            'date'            => ':attribute harus berupa tanggal.',
            'before_or_equal' => ':attribute tidak boleh melebihi hari ini.',
        ], [
            'user_id'        => 'Peminjam',
            'buku_id'        => 'Buku',
            'tanggal_pinjam' => 'Tanggal pinjam',
        ]);
    }

    private function pastikanStokAda(Buku $buku): void
    {
        if ($buku->stok_tersedia < 1) {
            throw ValidationException::withMessages([
                'buku_id' => 'Stok buku "' . $buku->judul_buku . '" sedang habis.',
            ]);
        }
    }

    private function daftarAnggota()
    {
        // Hanya anggota (role user) yang bisa meminjam
        return User::where('role', 'user')->orderBy('name')->get();
    }

    private function daftarBuku(?int $bukuSaatIni = null)
    {
        // Buku yang stoknya masih ada, ditambah buku yang sedang dipinjam (saat edit)
        return Buku::where('stok_tersedia', '>', 0)
            ->when($bukuSaatIni, fn($query) => $query->orWhere('id', $bukuSaatIni))
            ->orderBy('judul_buku')
            ->get();
    }

    private function tolak(string $pesan)
    {
        return redirect()->route('admin.peminjaman.index')->with('error', $pesan);
    }
}

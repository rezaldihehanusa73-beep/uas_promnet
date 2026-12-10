<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.buku'])
            // Pencarian: nama peminjam atau judul buku (melalui relasi peminjaman)
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->whereHas('peminjaman.user', fn ($user) => $user->where('name', 'like', "%{$cari}%"))
                        ->orWhereHas('peminjaman.buku', fn ($buku) => $buku->where('judul_buku', 'like', "%{$cari}%"));
                });
            })
            // Filter status: menunggu / diterima
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    /**
     * Form admin mencatat pengembalian langsung (misalnya buku diserahkan di meja petugas).
     */
    public function create()
    {
        $daftarPeminjaman = $this->peminjamanBelumKembali();

        return view('admin.pengembalian.create', compact('daftarPeminjaman'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'peminjaman_id'        => [
                'required',
                // Hanya peminjaman yang sedang dipinjam dan belum punya data pengembalian
                Rule::exists('peminjaman', 'id')->where('status', 'dipinjam'),
                Rule::unique('pengembalian', 'peminjaman_id'),
            ],
            'tanggal_dikembalikan' => 'required|date|before_or_equal:today',
        ], [
            'required'        => ':attribute wajib diisi.',
            'exists'          => ':attribute tidak valid atau bukunya tidak sedang dipinjam.',
            'unique'          => ':attribute ini sudah memiliki data pengembalian.',
            'date'            => ':attribute harus berupa tanggal.',
            'before_or_equal' => ':attribute tidak boleh melebihi hari ini.',
        ], [
            'peminjaman_id'        => 'Peminjaman',
            'tanggal_dikembalikan' => 'Tanggal kembali',
        ]);

        $peminjaman = Peminjaman::findOrFail($data['peminjaman_id']);

        if ($data['tanggal_dikembalikan'] < $peminjaman->tanggal_peminjaman->toDateString()) {
            return back()->withInput()
                ->withErrors(['tanggal_dikembalikan' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.']);
        }

        DB::transaction(function () use ($data, $peminjaman) {
            // Dicatat oleh admin, jadi langsung dianggap sudah diverifikasi
            Pengembalian::create([
                'peminjaman_id'        => $peminjaman->id,
                'admin_id'             => Auth::id(),
                'tanggal_dikembalikan' => $data['tanggal_dikembalikan'],
                'status'               => 'diterima',
            ]);

            $this->selesaikanPeminjaman($peminjaman);
        });

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian berhasil dicatat. Stok buku bertambah 1.');
    }

    public function edit(Pengembalian $pengembalian)
    {
        return view('admin.pengembalian.edit', compact('pengembalian'));
    }

    public function update(Request $request, Pengembalian $pengembalian)
    {
        $tanggalPinjam = $pengembalian->peminjaman->tanggal_peminjaman->toDateString();

        $data = $request->validate([
            'tanggal_dikembalikan' => "required|date|after_or_equal:{$tanggalPinjam}|before_or_equal:today",
        ], [
            'required'        => ':attribute wajib diisi.',
            'date'            => ':attribute harus berupa tanggal.',
            'after_or_equal'  => ':attribute tidak boleh sebelum tanggal pinjam.',
            'before_or_equal' => ':attribute tidak boleh melebihi hari ini.',
        ], [
            'tanggal_dikembalikan' => 'Tanggal kembali',
        ]);

        $pengembalian->update([
            'tanggal_dikembalikan' => $data['tanggal_dikembalikan'],
            'admin_id'             => Auth::id(), // admin yang terakhir mengubah
        ]);

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Data pengembalian berhasil diperbarui.');
    }

    /**
     * Admin memverifikasi bahwa buku sudah benar-benar diterima petugas.
     * Baru di sini stok bertambah dan peminjaman dinyatakan selesai.
     */
    public function terima(Pengembalian $pengembalian)
    {
        $berhasil = DB::transaction(function () use ($pengembalian) {
            // Kunci baris agar tombol yang diklik dua kali tidak menambah stok dua kali
            $pengembalian = Pengembalian::lockForUpdate()->findOrFail($pengembalian->id);

            if ($pengembalian->status !== 'menunggu') {
                return false;
            }

            $pengembalian->update([
                'status'   => 'diterima',
                'admin_id' => Auth::id(), // admin yang memverifikasi
            ]);

            $this->selesaikanPeminjaman($pengembalian->peminjaman);

            return true;
        });

        if (! $berhasil) {
            return $this->tolak('Pengembalian ini sudah diverifikasi sebelumnya.');
        }

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian diverifikasi. Stok buku bertambah 1.');
    }

    /**
     * Admin menolak pengajuan pengembalian (misalnya buku belum diserahkan).
     * Pengajuan dihapus, peminjaman tetap berstatus Dipinjam, dan user bisa mengajukan lagi.
     */
    public function tolakPengajuan(Pengembalian $pengembalian)
    {
        if ($pengembalian->status !== 'menunggu') {
            return $this->tolak('Pengembalian yang sudah diverifikasi tidak dapat ditolak.');
        }

        $pengembalian->delete();

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Pengajuan pengembalian ditolak. Buku tetap tercatat dipinjam.');
    }

    public function destroy(Pengembalian $pengembalian)
    {
        // Pengajuan yang belum diverifikasi belum mengubah stok, jadi cukup dihapus
        if ($pengembalian->status === 'menunggu') {
            $pengembalian->delete();

            return redirect()->route('admin.pengembalian.index')
                ->with('success', 'Pengajuan pengembalian dihapus. Buku tetap tercatat dipinjam.');
        }

        $berhasil = DB::transaction(function () use ($pengembalian) {
            $peminjaman = $pengembalian->peminjaman;
            $buku = Buku::lockForUpdate()->findOrFail($peminjaman->buku_id);

            // Menghapus pengembalian = buku dianggap belum kembali, jadi stok dikurangi lagi.
            // Jika eksemplarnya sudah dipinjam orang lain, penghapusan dibatalkan.
            if ($buku->stok_tersedia < 1) {
                return false;
            }

            $pengembalian->delete();
            $peminjaman->update(['status' => 'dipinjam']);
            $buku->decrement('stok_tersedia');

            return true;
        });

        if (! $berhasil) {
            return $this->tolak('Pengembalian tidak dapat dihapus karena stok buku sedang dipinjam semua.');
        }

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Data pengembalian dihapus. Status peminjaman kembali menjadi Dipinjam.');
    }

    // Peminjaman selesai: status menjadi dikembalikan dan stok buku bertambah.
    // Dipakai oleh store() dan terima(). Panggil di dalam DB::transaction.
    private function selesaikanPeminjaman(Peminjaman $peminjaman): void
    {
        $peminjaman->update(['status' => 'dikembalikan']);
        Buku::lockForUpdate()->findOrFail($peminjaman->buku_id)->increment('stok_tersedia');
    }

    // Peminjaman yang bukunya masih di tangan anggota dan belum ada data pengembaliannya
    private function peminjamanBelumKembali()
    {
        return Peminjaman::with(['user', 'buku'])
            ->where('status', 'dipinjam')
            ->whereDoesntHave('pengembalian')
            ->orderBy('batas_pengembalian')
            ->get();
    }

    private function tolak(string $pesan)
    {
        return redirect()->route('admin.pengembalian.index')->with('error', $pesan);
    }
}

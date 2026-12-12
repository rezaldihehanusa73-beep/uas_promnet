<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.buku'])
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->whereHas('peminjaman.user', fn($user) => $user->where('name', 'like', "%{$cari}%"))
                        ->orWhereHas('peminjaman.buku', fn($buku) => $buku->where('judul_buku', 'like', "%{$cari}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    /**
     * Form admin mencatat pengembalian langsung (buku diserahkan di meja petugas).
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

        // Tanggal pinjam baru diketahui setelah peminjaman dipilih, jadi dicek di sini
        if ($data['tanggal_dikembalikan'] < $peminjaman->tanggal_peminjaman->toDateString()) {
            return back()->withInput()
                ->withErrors(['tanggal_dikembalikan' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.']);
        }

        Pengembalian::create([
            'peminjaman_id'        => $peminjaman->id,
            'admin_id'             => Auth::id(),
            'tanggal_dikembalikan' => $data['tanggal_dikembalikan'],
        ]);

        $this->selesaikanPeminjaman($peminjaman);

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian berhasil dicatat. Stok buku bertambah 1.');
    }

    public function show(Pengembalian $pengembalian)
    {
        return view('admin.pengembalian.show', compact('pengembalian'));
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
            'admin_id'             => Auth::id(),
        ]);

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Data pengembalian berhasil diperbarui.');
    }

    public function destroy(Pengembalian $pengembalian)
    {
        $peminjaman = $pengembalian->peminjaman;
        $buku = $peminjaman->buku;

        if ($buku->stok_tersedia < 1) {
            return $this->tolak('Pengembalian tidak dapat dihapus karena stok buku sedang dipinjam semua.');
        }

        $pengembalian->delete();
        $peminjaman->update(['status' => 'dipinjam']);
        $buku->kurangiStok();

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Data pengembalian dihapus. Status peminjaman kembali menjadi Dipinjam.');
    }

    private function selesaikanPeminjaman(Peminjaman $peminjaman): void
    {
        $peminjaman->update(['status' => 'dikembalikan']);
        $peminjaman->buku->tambahStok();
    }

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

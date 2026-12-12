<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->whereHas('user', fn($user) => $user->where('name', 'like', "%{$cari}%"))
                        ->orWhereHas('buku', fn($buku) => $buku->where('judul_buku', 'like', "%{$cari}%"));
                });
            })
            ->when($request->status, fn($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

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

        $buku = Buku::findOrFail($data['buku_id']);

        if ($buku->stok_tersedia < 1) {
            return $this->tolakStokHabis($buku);
        }

        $tanggalPinjam = Carbon::parse($data['tanggal_pinjam']);

        Peminjaman::create([
            'user_id'            => $data['user_id'],
            'buku_id'            => $buku->id,
            'admin_id'           => Auth::id(),
            'tanggal_peminjaman' => $tanggalPinjam,
            'batas_pengembalian' => $tanggalPinjam->copy()->addDays(config('perpustakaan.lama_pinjam')),
            'status'             => 'dipinjam',
        ]);

        $buku->kurangiStok();

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function show(Peminjaman $peminjaman)
    {
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $anggota = $this->daftarAnggota();
        $buku = $this->daftarBuku($peminjaman->buku_id);

        return view('admin.peminjaman.edit', compact('peminjaman', 'anggota', 'buku'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $data = $this->validasi($request);
        $masihDipinjam = $peminjaman->status === 'dipinjam';

        if ($masihDipinjam && $data['buku_id'] != $peminjaman->buku_id) {
            $bukuBaru = Buku::findOrFail($data['buku_id']);

            if ($bukuBaru->stok_tersedia < 1) {
                return $this->tolakStokHabis($bukuBaru);
            }

            $peminjaman->buku->tambahStok();
            $bukuBaru->kurangiStok();
        }

        if (! $masihDipinjam) {
            $tanggalKembali = $peminjaman->pengembalian->tanggal_dikembalikan->toDateString();

            if ($data['tanggal_pinjam'] > $tanggalKembali) {
                return back()->withInput()
                    ->withErrors(['tanggal_pinjam' => 'Tanggal pinjam tidak boleh setelah tanggal kembali.']);
            }
        }

        $tanggalPinjam = Carbon::parse($data['tanggal_pinjam']);

        $peminjaman->update([
            'user_id'            => $data['user_id'],
            'buku_id'            => $data['buku_id'],
            'tanggal_peminjaman' => $tanggalPinjam,
            'batas_pengembalian' => $tanggalPinjam->copy()->addDays(config('perpustakaan.lama_pinjam')),
        ]);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        // Buku yang belum kembali dikembalikan ke stok
        if ($peminjaman->status === 'dipinjam') {
            $peminjaman->buku->tambahStok();
        }

        // Data pengembalian ikut terhapus (cascadeOnDelete)
        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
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

    private function tolakStokHabis(Buku $buku)
    {
        return back()->withInput()
            ->withErrors(['buku_id' => 'Stok buku "' . $buku->judul_buku . '" sedang habis.']);
    }

    private function daftarAnggota()
    {
        return User::where('role', 'user')->orderBy('name')->get();
    }

    private function daftarBuku(?int $bukuIdSaatIni = null)
    {
        return Buku::where('stok_tersedia', '>', 0)
            ->when($bukuIdSaatIni, fn($query) => $query->orWhere('id', $bukuIdSaatIni))
            ->orderBy('judul_buku')
            ->get();
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $buku = Buku::with('kategori')
            ->withCount('peminjaman')
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->where('judul_buku', 'like', "%{$cari}%")
                        ->orWhere('penulis', 'like', "%{$cari}%");
                });
            })
            ->orderBy('judul_buku')
            ->paginate(5)
            ->withQueryString();

        return view('admin.data-buku', compact('buku'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $buku = new Buku();

        return view('admin.buku.create', compact('kategori', 'buku'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['stok_tersedia'] = $data['stok_total'];
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('cover', 'public');
        }
        Buku::create($data);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.buku.edit', compact('kategori', 'buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $this->validasi($request);
        $dipinjam = $buku->jumlahDipinjam();

        if ($data['stok_total'] < $dipinjam) {
            return back()->withInput()
                ->withErrors(['stok_total' => "Stok total minimal {$dipinjam}, karena {$dipinjam} eksemplar sedang dipinjam."]);
        }

        $data['stok_tersedia'] = $data['stok_total'] - $dipinjam;

        if ($request->hasFile('cover')) {
            $this->hapusCover($buku);
            $data['cover'] = $request->file('cover')->store('cover', 'public');
        }

        $buku->update($data);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->peminjaman()->exists()) {
            return redirect()->route('admin.buku.index')
                ->with('error', 'Buku "' . $buku->judul_buku . '" memiliki riwayat peminjaman, sehingga tidak dapat dihapus.');
        }

        $this->hapusCover($buku);
        $buku->delete();

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku "' . $buku->judul_buku . '" berhasil dihapus.');
    }

    /**
     * Aturan validasi yang dipakai bersama oleh store() dan update().
     */
    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'kategori_id'  => 'required|exists:kategori,id',
            'judul_buku'   => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'penerbit'     => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer|min:1000|max:' . date('Y'),
            'deskripsi'    => 'nullable|string|max:2000',
            'stok_total'   => 'required|integer|min:0|max:1000',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
            'exists'   => 'Kategori yang dipilih tidak valid.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat JPG, PNG, atau WEBP.',
        ], [
            'kategori_id'  => 'Kategori',
            'judul_buku'   => 'Judul buku',
            'penulis'      => 'Penulis',
            'penerbit'     => 'Penerbit',
            'tahun_terbit' => 'Tahun terbit',
            'deskripsi'    => 'Deskripsi',
            'stok_total'   => 'Stok total',
            'cover'        => 'Cover',
        ]);

        unset($data['cover']);

        return $data;
    }

    private function hapusCover(Buku $buku): void
    {
        if ($buku->cover && str_starts_with($buku->cover, 'cover/')) {
            Storage::disk('public')->delete($buku->cover);
        }
    }
}

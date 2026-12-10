<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'kategori_id',
        'judul_buku',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'deskripsi',
        'cover',
        'stok_total',
        'stok_tersedia',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    // Alamat gambar cover: dipanggil sebagai $buku->cover_url
    public function getCoverUrlAttribute(): string
    {
        if (! $this->cover) {
            return asset('assetsUser/img/perpus_logo_aja.png');   // gambar bawaan
        }

        return str_starts_with($this->cover, 'buku/')
            ? asset('assetsUser/img/' . $this->cover)             // gambar template (dari seeder)
            : asset('storage/' . $this->cover);                   // hasil upload admin
    }

    // Jumlah eksemplar yang sedang dipinjam (belum dikembalikan)
    public function jumlahDipinjam(): int
    {
        return $this->peminjaman()->where('status', 'dipinjam')->count();
    }
}

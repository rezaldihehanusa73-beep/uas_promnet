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
        return $this->belongsTo(Kategori::class);
    }

    // Satu buku dapat dipinjam berkali-kali
    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function getCoverUrlAttribute(): string
    {
        if (! $this->cover) {
            return asset('assetsUser/img/perpus_logo_aja.png');
        }

        return str_starts_with($this->cover, 'buku/')
            ? asset('assetsUser/img/' . $this->cover)
            : asset('storage/' . $this->cover);
    }

    public function jumlahDipinjam(): int
    {
        return $this->peminjaman()->where('status', 'dipinjam')->count();
    }

    public function tambahStok(): void
    {
        $this->update(['stok_tersedia' => $this->stok_tersedia + 1]);
    }

    public function kurangiStok(): void
    {
        $this->update(['stok_tersedia' => $this->stok_tersedia - 1]);
    }
}

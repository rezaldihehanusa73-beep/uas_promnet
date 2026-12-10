<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'peminjaman_id',
        'admin_id',
        'tanggal_dikembalikan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dikembalikan' => 'date',
        ];
    }

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Menghitung jumlah hari keterlambatan.
     * Rumus: tanggal buku dikembalikan - batas kembali.
     */
    public function hariTerlambat(): int
    {
        $batas = $this->peminjaman->batas_pengembalian;
        $tanggalKembali = $this->tanggal_dikembalikan;

        if (! $batas || ! $tanggalKembali || $tanggalKembali->lte($batas)) {
            return 0;
        }

        return (int) $batas->diffInDays($tanggalKembali);
    }
}

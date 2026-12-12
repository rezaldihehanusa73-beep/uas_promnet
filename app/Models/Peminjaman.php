<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'buku_id',
        'admin_id',
        'tanggal_peminjaman',
        'batas_pengembalian',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_peminjaman' => 'date',
            'batas_pengembalian' => 'date',
        ];
    }

    // Anggota yang meminjam
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class);
    }

    public function hariTerlambat(): int
    {
        if ($this->pengembalian) {
            return $this->pengembalian->hariTerlambat();
        }

        if ($this->batas_pengembalian->gte(today())) {
            return 0;
        }

        return (int) $this->batas_pengembalian->diffInDays(today());
    }

    public function sisaHari(): int
    {
        return (int) today()->diffInDays($this->batas_pengembalian, false);
    }
}

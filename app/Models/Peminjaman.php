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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class, 'peminjaman_id');
    }

    /**
     * Apakah user sudah mengajukan pengembalian yang belum diverifikasi admin?
     */
    public function menungguVerifikasiPengembalian(): bool
    {
        return $this->status === 'dipinjam' && $this->pengembalian?->status === 'menunggu';
    }
}

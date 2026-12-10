<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'user_id');
    }

    public function peminjamanDikelola(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'admin_id');
    }

    public function pengembalianDikelola(): HasMany
    {
        return $this->hasMany(Pengembalian::class, 'admin_id');
    }

    /**
     * Mengecek apakah pengguna ini seorang admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}

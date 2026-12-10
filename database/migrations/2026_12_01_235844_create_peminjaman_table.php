<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('buku_id')
                ->constrained('buku')
                ->restrictOnDelete();

            $table->foreignId('admin_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            // Diisi saat admin menyetujui (masih kosong selama status "menunggu")
            $table->date('tanggal_peminjaman')->nullable();
            $table->date('batas_pengembalian')->nullable();
            // menunggu -> dipinjam (disetujui) atau ditolak; dipinjam -> dikembalikan
            $table->enum('status', ['menunggu', 'dipinjam', 'ditolak', 'dikembalikan'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};

<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $fiksi = Kategori::where('nama_kategori', 'Fiksi')->first();
        $nonfiksi = Kategori::where('nama_kategori', 'Nonfiksi')->first();

        Buku::create([
            'kategori_id'   => $fiksi->id,
            'judul_buku'    => '3726 MDPL',
            'penulis'       => 'Nurwina Sari',
            'tahun_terbit'  => 2024,
            'cover'         => 'buku/3726 MDPL_2024.jpeg',
            'stok_total'    => 5,
            'stok_tersedia' => 5,
        ]);

        Buku::create([
            'kategori_id'   => $fiksi->id,
            'judul_buku'    => 'Laut Bercerita',
            'penulis'       => 'Leila S. Chudori',
            'tahun_terbit'  => 2017,
            'cover'         => 'buku/Laut Bercerita_2017.jpg',
            'stok_total'    => 3,
            'stok_tersedia' => 3,
        ]);

        Buku::create([
            'kategori_id'   => $fiksi->id,
            'judul_buku'    => 'Anak Rantau',
            'penulis'       => 'A. Fuadi',
            'tahun_terbit'  => 2019,
            'cover'         => 'buku/Anak Rantau_2019.png',
            'stok_total'    => 4,
            'stok_tersedia' => 4,
        ]);

        Buku::create([
            'kategori_id'   => $nonfiksi->id,
            'judul_buku'    => 'Madilog',
            'penulis'       => 'Tan Malaka',
            'tahun_terbit'  => 1943,
            'cover'         => 'buku/Madilog_1943.jpg',
            'stok_total'    => 0,
            'stok_tersedia' => 0,
        ]);

        Buku::create([
            'kategori_id'   => $nonfiksi->id,
            'judul_buku'    => 'Berani Tidak Disukai',
            'penulis'       => 'Ichiro Kishimi dan Fumitake Koga',
            'penerbit'      => 'Gramedia Pustaka Utama',
            'tahun_terbit'  => 2019,
            'cover'         => 'buku/Berani tidak disukai_2019.jpg',
            'stok_total'    => 3,
            'stok_tersedia' => 3,
        ]);
    }
}

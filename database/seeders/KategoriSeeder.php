<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = ['Fiksi', 'Nonfiksi', 'Sejarah', 'Sains', 'Teknologi'];

        foreach ($daftar as $nama) {
            Kategori::create(['nama_kategori' => $nama]);
        }
    }
}

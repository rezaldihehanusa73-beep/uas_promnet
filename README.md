# Perpus Gaskeun

Perpus Gaskeun adalah sistem informasi peminjaman buku berbasis web. Aplikasi ini dibuat untuk memenuhi tugas UAS mata kuliah Pemrograman Internet.

Aplikasi ini dibangun dengan Laravel 12, basis data MySQL atau MariaDB melalui XAMPP, dan Laravel Breeze untuk fitur masuk serta pendaftaran akun. Halaman anggota memakai templat Bootstrap, sedangkan halaman admin memakai templat KaiAdmin.

## Fitur

### Pengunjung

- Melihat beranda yang menampilkan buku yang paling sering dipinjam.
- Melihat katalog buku, mencari buku berdasarkan judul atau penulis, dan menyaring buku berdasarkan kategori.
- Mendaftar akun baru dan masuk ke aplikasi.

### Anggota

- Meminjam buku secara langsung tanpa menunggu persetujuan admin.
- Mengembalikan buku secara langsung tanpa menunggu verifikasi admin.
- Melihat riwayat peminjaman, batas pengembalian, sisa hari pinjam, dan keterlambatan.
- Mengubah nama, surel, dan kata sandi pada halaman profil.

### Admin

- Melihat dasbor yang berisi ringkasan jumlah judul, eksemplar, anggota, peminjaman, pengembalian, buku yang sedang dipinjam, dan peminjaman yang terlambat.
- Mengelola data buku, termasuk mengunggah gambar sampul.
- Mengelola data peminjaman dan pengembalian yang dilengkapi pencarian dan halaman detail.
- Menyaring data peminjaman berdasarkan status.

## Akun Latihan

Akun berikut dibuat oleh `UserSeeder` dan dapat dibuat ulang dengan perintah `php artisan migrate:fresh --seed`.

Akun admin

- Surel: admin@perpusgaskeun.test
- Kata sandi: password

Akun anggota

- Surel: user@perpusgaskeun.test
- Kata sandi: password

## Cara Menjalankan

1. Pastikan PHP versi 8.2 atau yang lebih baru, Composer, Node.js, dan XAMPP sudah terpasang.

2. Pasang semua dependensi.

   ```
   composer install
   npm install
   npm run build
   ```

3. Salin berkas konfigurasi, lalu buat kunci aplikasi.

   ```
   copy .env.example .env
   php artisan key:generate
   ```

4. Buat basis data kosong melalui phpMyAdmin, kemudian sesuaikan isian `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada berkas `.env`.

5. Jalankan migrasi dan seeder, lalu buat tautan folder storage agar gambar sampul hasil unggahan dapat ditampilkan.

   ```
   php artisan migrate --seed
   php artisan storage:link
   ```

6. Jalankan aplikasi dengan perintah berikut, lalu buka alamat http://127.0.0.1:8000 pada peramban.

   ```
   php artisan serve
   ```

## Aturan Peminjaman

- Setiap peminjaman berlaku untuk satu eksemplar buku.
- Anggota tidak dapat meminjam judul yang sama sebelum buku tersebut dikembalikan.
- Buku yang stok tersedianya habis tidak dapat dipinjam.
- Stok tersedia berkurang satu ketika buku dipinjam dan bertambah satu ketika buku dikembalikan.
- Batas pengembalian adalah tujuh hari sejak tanggal pinjam. Lama pinjam dapat diubah pada berkas `config/perpustakaan.php`.
- Anggota hanya dapat mengembalikan buku yang dipinjamnya sendiri.
- Keterlambatan dihitung dari selisih hari antara tanggal pengembalian dan batas pengembalian. Buku yang dikembalikan tepat pada tanggal batas tidak dihitung terlambat.
- Keterlambatan hanya dicatat dan ditampilkan. Aplikasi ini tidak mengenakan denda.
- Admin tetap dapat mencatat peminjaman dan pengembalian secara langsung, misalnya ketika buku diserahkan di meja petugas.
- Data peminjaman yang sudah dikembalikan tidak dapat dihapus karena menjadi riwayat transaksi.
- Buku yang memiliki riwayat peminjaman tidak dapat dihapus.
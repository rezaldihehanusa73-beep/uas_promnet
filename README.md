# Perpus Gaskeun

Sistem informasi peminjaman buku berbasis web, dibuat untuk tugas UAS mata kuliah Pemrograman Internet.

Dibangun dengan Laravel 12, MySQL/MariaDB (XAMPP), Laravel Breeze, template Bootstrap untuk halaman user, dan template KaiAdmin untuk halaman admin.

## Fitur

**Pengunjung (tanpa login)**
- Beranda dengan daftar buku terpopuler
- Katalog buku dengan pencarian judul/penulis dan filter kategori
- Register dan login

**User (anggota)**
- Mengajukan peminjaman buku (menunggu persetujuan admin)
- Mengajukan pengembalian buku (menunggu verifikasi admin)
- Melihat status pengajuan, riwayat peminjaman, batas pengembalian, dan keterlambatan
- Mengubah profil dan password

**Admin**
- Dashboard ringkasan (statistik, pengajuan yang menunggu, dan peminjaman terlambat)
- CRUD data buku dengan upload cover
- Menyetujui/menolak pengajuan peminjaman dan memverifikasi/menolak pengajuan pengembalian
- CRUD peminjaman dan pengembalian (dengan pencarian dan filter status)

## Akun Latihan

Akun berikut dibuat oleh `UserSeeder` dan dapat dibuat ulang dengan `php artisan migrate:fresh --seed`.

| Role  | Email                    | Password   |
|-------|--------------------------|------------|
| Admin | admin@perpusgaskeun.test | password   |
| User  | user@perpusgaskeun.test  | password   |

## Cara Menjalankan

1. Pastikan PHP 8.2+, Composer, Node.js, dan XAMPP (MySQL) sudah terpasang.
2. Pasang dependensi:
   ```
   composer install
   npm install
   npm run build
   ```
3. Salin file konfigurasi dan buat application key:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database kosong di phpMyAdmin, lalu sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di file `.env`.
5. Jalankan migration dan seeder, lalu buat tautan folder storage (untuk cover hasil upload):
   ```
   php artisan migrate --seed
   php artisan storage:link
   ```
6. Jalankan server:
   ```
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.

## Aturan Bisnis

- 1 peminjaman = 1 eksemplar buku; satu user tidak dapat mengajukan/meminjam judul yang sama dua kali sebelum dikembalikan.
- Alur peminjaman: user mengajukan (Menunggu) → admin menyetujui (Dipinjam) atau menolak (Ditolak, tetap tersimpan sebagai riwayat).
- Stok buku berkurang saat admin menyetujui, bukan saat user mengajukan.
- Tanggal pinjam = tanggal disetujui admin; batas pengembalian = tanggal pinjam + 7 hari.
- Alur pengembalian: user mengajukan (Menunggu Verifikasi) → admin menerima (Dikembalikan, stok bertambah) atau menolak (pengajuan dihapus, buku tetap Dipinjam).
- Peminjaman dan pengembalian yang dicatat langsung oleh admin dianggap sudah disetujui/diverifikasi.
- Keterlambatan = tanggal pengajuan pengembalian − batas pengembalian (dalam hari). Pengembalian tepat pada tanggal batas tidak dihitung terlambat.
- Keterlambatan hanya dicatat dan ditampilkan; sistem tidak mengenakan denda.

Pengaturan masa pinjam ada di `config/perpustakaan.php`.

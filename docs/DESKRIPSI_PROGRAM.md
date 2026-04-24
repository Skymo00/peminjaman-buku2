# Deskripsi Program

Aplikasi ini adalah sistem peminjaman buku berbasis web untuk perpustakaan sekolah digital yang berjalan di localhost. Sistem dibagi menjadi dua peran utama:

1. `Admin`
   Mengelola data buku, user, dan transaksi peminjaman/pengembalian.
2. `Siswa`
   Mendaftar user, login, mencari buku, meminjam buku, dan mengembalikannya.

## Modul Utama

1. `Autentikasi`
   Login admin dan login siswa menggunakan `username` dan `password`.
2. `Pendaftaran User`
   Siswa dapat mendaftar akun sendiri sebelum login.
3. `Kelola Data Buku`
   Admin dapat menambah, mengubah, mencari, dan menghapus buku.
4. `Kelola User`
   Admin dapat mengelola data user siswa dan status aktif akun.
5. `Kelola Transaksi`
   Admin dapat membuat, mengubah, dan menghapus transaksi.
6. `Peminjaman dan Pengembalian`
   Siswa melakukan peminjaman dan pengembalian dari dashboard.

## Akun Demo

- Admin
  Username: `admin`
  Password: `admin123`
- Siswa
  Username: `siswa1`
  Password: `siswa123`

## Teknologi

- Laravel 13
- PHP 8.3
- SQLite untuk mode jalan cepat lokal
- File `database/peminjaman_buku.sql` sebagai skema database utama versi SQL

# Manual Singkat Penggunaan

## Menjalankan Aplikasi

1. Pastikan PHP dan Composer aktif di Laragon.
2. Buka folder project: `c:\laragon\www\peminjaman-buku2`
3. Jalankan:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

4. Buka alamat:

```text
http://127.0.0.1:8000
```

Catatan:
- Project sudah memakai `database/database.sqlite`, jadi bisa langsung jalan tanpa membuat database MySQL.
- Jika ingin memakai MySQL/MariaDB, Anda bisa import file `database/peminjaman_buku.sql` lalu menyesuaikan `.env`.

## Alur Penggunaan Admin

1. Login sebagai admin.
2. Masuk ke dashboard admin.
3. Pilih menu `Data Buku`, `Kelola User`, atau `Transaksi`.
4. Lakukan CRUD sesuai kebutuhan.

## Alur Penggunaan Siswa

1. Jika belum punya akun, pilih `Daftar User`.
2. Login sebagai siswa.
3. Cari buku dari dashboard.
4. Klik `Pinjam Buku`.
5. Untuk mengembalikan, gunakan form `Kembalikan` pada tabel pinjaman aktif.

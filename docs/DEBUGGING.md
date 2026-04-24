# Catatan Debugging

## Pemeriksaan yang Sudah Dilakukan

1. `php artisan route:list`
   Semua route utama admin dan siswa terdaftar dengan benar.
2. `php artisan migrate:fresh --seed`
   Migrasi dan data awal berhasil dibuat tanpa error.
3. `php artisan test`
   Semua test lulus.

## Test yang Dibuat

1. Halaman utama dapat diakses dengan status `200`.
2. Siswa dapat daftar, meminjam buku, lalu mengembalikannya.
3. Dashboard admin tidak bisa diakses oleh user dengan role siswa.

## Perbaikan Saat Proses Pengerjaan

1. Test bawaan Laravel gagal karena aplikasi sekarang memakai tabel baru.
   Solusi: test diubah menggunakan `RefreshDatabase`.
2. Aplikasi perlu tetap tampil walau asset Vite belum dibuild.
   Solusi: ditambahkan fallback ke `public/app.css` dan `public/app.js`.

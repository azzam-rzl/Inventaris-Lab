# Inventaris Lab

Inventaris Lab adalah aplikasi web untuk mencatat lokasi dan kondisi peralatan laboratorium komputer. Setiap unit memiliki kode unik agar petugas bisa membedakan dua barang sejenis di ruangan yang sama.

## Fitur

- Login admin menggunakan username dan kata sandi. Buat kredensial akun pertama dengan perintah `php artisan inventaris:buat-petugas` setelah menjalankan migration.
- Tambah, lihat daftar, ubah, dan hapus barang, kategori, ruangan, serta penanggung jawab.
- Catat kondisi barang sebagai Baik, Perlu Perbaikan, atau Rusak.
- Kode barang dan ruangan divalidasi supaya unik. Data kategori, ruangan, dan penanggung jawab yang masih dipakai perlu dilepas dari data terkait sebelum bisa dihapus.


## Teknologi dan database

Laravel 13, Eloquent ORM, Blade, Bootstrap 5.3, dan SQLite/Mysql. CSS Bootstrap sudah tersedia di folder `public/css` sehingga aplikasi dapat ditampilkan tanpa koneksi internet setelah dependensi dipasang.

## Cara menjalankan

Siapkan PHP 8.3 atau lebih baru, Composer, dan ekstensi `pdo_sqlite`. Buka terminal di folder proyek yang baru di-clone, lalu jalankan perintah berikut.

```powershell
composer setup
php artisan inventaris:buat-petugas
php artisan serve
```

`composer setup` menyiapkan konfigurasi lokal dan database SQLite, lalu menjalankan migration dan mengisi data contoh. Perintah `inventaris:buat-petugas` meminta nama, username, dan kata sandi. Buka [Inventaris Lab](http://127.0.0.1:8000) dan masuk dengan akun yang baru dibuat.

Jika memakai MySQL, siapkan database kosong dan ekstensi `pdo_mysql`. Sesuaikan nilai `DB_*` dalam `.env`, jalankan `php artisan migrate --seed`, lalu buat akun pada database MySQL dengan `php artisan inventaris:buat-petugas`.


## Pembuat

1. Muhammad Rizal Al Multazzam - 10123912 - IF12

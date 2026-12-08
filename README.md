# Aplikasi Pembentukan Tim Pegawai - RSUD Cengkareng (TEST LARAVEL HANDMADE)
https://test-laravel-handmade-vercel-fronte.vercel.app

Struktur:
- `database.sql`  : struktur tabel (mst_tim, pegawai, trx_tim_peg)
- `backend/`      : API PHP 8.3 + Eloquent (`index.php` API, `db.php` koneksi + model, `seed.php` seeder, `.env` kredensial)
- `frontend/`     : `index.html` (Bootstrap + jQuery AJAX)

## Cara menjalankan
1. Jalankan `database.sql` di database MySQL, untuk membuat struktur lengkap tabel database sesuai ketentuan gambar diagram soal. Pastikan database bisa diakses public online.
2. Isi `backend/.env` semua variabel key dengan koneksi ke database MySQL.
   Kalau penyedia database memberi file sertifikat CA, taruh di folder `backend` lalu isi `DB_SSL_CA=namafile.pem` (optional).
3. Di terminal (folder backend):
   ```
   cd backend
   composer install
   php seed.php
   php -S localhost:8000 index.php
   ```
5. Terminal kedua (folder frontend):
   ```
   cd frontend
   php -S localhost:8080
   ```
   Buka http://localhost:8080

Requirement: PHP 8.3 dan Composer.

## Hasil link deployment (sementara)
https://test-laravel-handmade-vercel-fronte.vercel.app 

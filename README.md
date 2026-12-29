# RuangKampus — Sistem Informasi Kegiatan Organisasi Kampus

Aplikasi utama berada di folder `laravel/` dan menggunakan Laravel 12, Blade, PHP, CSS, JavaScript, serta MySQL/MariaDB. Folder pratinjau React/Vite dan konfigurasi Figma Make yang tidak dipakai aplikasi Laravel telah dihapus agar paket lebih ringkas.

## Menjalankan aplikasi di Windows (XAMPP)

1. Siapkan XAMPP dengan PHP 8.2+ dan Composer 2. Aktifkan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, dan `zip` pada `C:\xampp\php\php.ini`.
2. Jalankan Apache dan MySQL/MariaDB melalui XAMPP. Buat database bernama `ruangkampus` melalui phpMyAdmin.
3. Buka terminal pada folder `laravel/`, lalu jalankan:

   ```bat
   composer install
   copy env.example .env
   php artisan key:generate
   ```

4. Sesuaikan konfigurasi database pada `.env` (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
5. Siapkan database, storage publik, dan akun admin:

   ```bat
   php artisan migrate
   php artisan storage:link
   php artisan admin:buat
   ```

   Masukkan kata sandi admin saat diminta. Tidak ada akun admin bawaan.
6. (Opsional) Isi data contoh dengan `php artisan db:seed`.
7. Jalankan `php artisan serve`, lalu buka `http://127.0.0.1:8000`. Login admin: `http://127.0.0.1:8000/admin/login`.

## Struktur folder penting

- `app/Models/` — representasi tabel dan relasi basis data.
- `app/Http/Controllers/` — logika untuk halaman publik, admin, dan login.
- `app/Http/Middleware/` — pembatas akses halaman administrator.
- `routes/web.php` — pemetaan URL ke controller.
- `database/migrations/` — struktur tabel basis data.
- `database/seeders/` — data contoh.
- `resources/views/` — template antarmuka Blade.
- `public/kampus.css` — seluruh aturan tampilan.
- `public/kampus.js` — interaksi antarmuka di browser.
- `public/images/` — aset gambar statis.

## Penjelasan kode

Setiap file PHP utama dan template Blade diberi komentar penjelas berbahasa Indonesia. Pada CSS dan JavaScript tersedia komentar pengantar serta penjelasan bagian utama. Komentar menjelaskan tanggung jawab file/fitur tanpa mengubah alur program.

## Fitur

- Katalog kategori dan organisasi/UKM.
- Daftar kegiatan dengan pencarian dan filter.
- Halaman profil organisasi dan detail kegiatan.
- Panel admin untuk mengelola kategori, organisasi, dan kegiatan.
- Unggah, ganti, perbesar, dan hapus pamflet kegiatan.
- Autentikasi admin dan validasi data.

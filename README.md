# Portal Berita

Tugas praktikum Framework Programming (Pertemuan 12 dan 13).
Laravel 13, MySQL, Tailwind CSS (CDN), Alpine.js (CDN).

## Fitur

- CRUD kategori dan berita (upload gambar, status draft/published, opsi slider)
- Dashboard admin
- Halaman pengunjung: beranda dengan slider, detail berita, halaman kategori

## Cara menjalankan

Syarat: PHP 8.3+, Composer, MySQL, koneksi internet.

```bash
git clone (https://github.com/Christianliot/portal-berita)
cd portal-berita
composer install
copy .env.example .env
php artisan key:generate
```

Buat database `portal_berita`, cek pengaturan DB di `.env`, lalu:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

- Situs: http://127.0.0.1:8000
- Admin: http://127.0.0.1:8000/admin

## Catatan

Halaman admin sengaja tanpa login (penyederhanaan untuk tugas).
Tidak untuk dipakai di produksi.

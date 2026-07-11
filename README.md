# Website Karang Taruna Desa Sukaresik

Website resmi Karang Taruna Desa Sukaresik â€” platform informasi dan manajemen organisasi kepemudaan berbasis web.

## Fitur

- **Halaman Publik**: Beranda, Profil (sejarah, visi misi, struktur organisasi tree), Berita, Agenda, Galeri, Anggota, Kontak
- **Admin Panel**: Dashboard, CRUD Berita/Agenda/Galeri/Anggota/Keuangan, Pengaturan situs, Manajemen pengguna
- **Struktur Organisasi Tree**: Tampilan hierarki dengan card berwarna dan garis penghubung
- **Dinamis**: Semua konten dikelola via admin panel, footer & header ambil data dari database
- **Responsive**: Tampilan mobile-friendly dengan Tailwind CSS

## Tech Stack

- **Backend**: Laravel 13, PHP 8.4
- **Frontend**: Blade, Tailwind CSS, Alpine.js, Vite
- **Database**: PostgreSQL 17
- **Server**: Nginx 1.26, Debian trixie

## Installasi

```bash
git clone https://github.com/aleaengineer/website-karangtaruna.git
cd website-karangtaruna
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
# setup database & .env
php artisan migrate --seed
php artisan storage:link
```

## Admin

- URL: `/admin/dashboard`
- Default login tersedia setelah seeding

## Kontak

Dibuat oleh **Farhan Ale** â€” [GitHub](https://github.com/aleaengineer)

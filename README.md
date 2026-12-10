# Kelas Online

Website kelas online sederhana untuk sebuah lembaga pelatihan teknologi. Terdiri dari **Landing Page** untuk pengunjung (melihat kelas dan mendaftar) dan **Dashboard Admin** untuk pengelola (mengelola kategori, kelas, dan pendaftar).

Dibuat sebagai technical test magang.

## Versi yang digunakan

| Komponen | Versi |
|---|---|
| PHP | 8.4.12 (minimal 8.3) |
| Laravel | 13 (framework v13.46.0) |
| Database | MySQL 8.4.3 |
| Composer | 2.x |
| Lingkungan lokal | Laragon 2026 (Apache, MySQL, Mailpit) |

## Template dan pustaka pihak ketiga

| Nama | Sumber | Keterangan |
|---|---|---|
| Bootstrap 5.3.3 | https://getbootstrap.com (CDN jsDelivr) | Framework CSS untuk Landing Page dan Dashboard |
| Bootstrap Icons 1.11.3 | https://icons.getbootstrap.com (CDN jsDelivr) | Ikon |
| placehold.co | https://placehold.co | Gambar sementara untuk kelas yang belum memiliki gambar |

Layout Dashboard Admin (sidebar, navbar, kartu ringkasan) dibuat sendiri di atas Bootstrap, tidak memakai template admin pihak ketiga. Konten kelas, kategori, dan pendaftar adalah data contoh (dummy) dari seeder.

## Fitur

**Landing Page**
- Hero, daftar kelas, detail kelas, dan informasi kontak
- Hanya kelas berstatus *published* yang tampil
- Pencarian (judul atau instruktur), filter kategori, dan pagination (6 per halaman)
- Formulir pendaftaran (nama, email, nomor telepon); satu email tidak bisa mendaftar dua kali di kelas yang sama
- Responsif di HP dan komputer

**Dashboard Admin** (wajib login)
- Login dan logout
- Ringkasan: jumlah kelas, jumlah pendaftar, dan 5 pendaftar terbaru
- CRUD kategori (kategori yang masih memiliki kelas tidak bisa dihapus)
- CRUD kelas: judul, deskripsi, kategori, instruktur, harga/gratis, gambar, status draft/published
- Pencarian, filter, dan pagination pada daftar kelas
- Kelola pendaftar: lihat per kelas, ubah status (pending, diterima, ditolak), cari, filter, dan pagination

**Fitur bonus yang dikerjakan**
- Ekspor data pendaftar ke CSV (mengikuti filter yang aktif)
- Email konfirmasi saat pendaftaran (dikirim lewat SMTP; di lokal memakai Mailpit)
- Automated test (PHPUnit, 5 feature test untuk pendaftaran dan ekspor)

## Cara instalasi

Prasyarat: PHP 8.3 atau lebih baru, Composer, MySQL (atau MariaDB/PostgreSQL), dan Git.

1. Clone repository dan masuk ke foldernya:

        git clone https://github.com/rafi1005-web/kelas-online.git
        cd kelas-online

2. Pasang dependensi:

        composer install

3. Salin file environment dan buat application key:

        cp .env.example .env
        php artisan key:generate

   (Di Windows PowerShell: `Copy-Item .env.example .env`)

4. Buat database kosong bernama `kelas_online` (collation `utf8mb4_unicode_ci`), lalu atur koneksinya di `.env`:

        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=kelas_online
        DB_USERNAME=root
        DB_PASSWORD=

   Catatan: di `.env.example` baris `DB_HOST`, `DB_PORT`, dan seterusnya diberi tanda `#` (komentar). Hapus tanda `#` tersebut agar pengaturan database berlaku.

   Untuk email konfirmasi di lokal (opsional, memakai Mailpit):

        MAIL_MAILER=smtp
        MAIL_HOST=127.0.0.1
        MAIL_PORT=1025
        MAIL_FROM_ADDRESS="noreply@kelasonline.test"

5. Jalankan migrasi dan seeder, lalu buat symbolic link untuk gambar:

        php artisan migrate --seed
        php artisan storage:link

6. Jalankan aplikasi:

        php artisan serve

   Buka http://127.0.0.1:8000. Email yang terkirim bisa dilihat di Mailpit (http://localhost:8025).

## Akun admin

Halaman login: http://127.0.0.1:8000/admin/login

| Email | Password |
|---|---|
| admin@kelasonline.test | password123 |

Akun dibuat oleh `AdminSeeder`. Ganti passwordnya jika aplikasi dipakai di luar keperluan demo.

## Data contoh

Seeder membuat 4 kategori, 12 kelas (10 published dan 2 draft), dan 3 pendaftar contoh dengan status berbeda.

## Menjalankan test

        php artisan test

Test memakai SQLite di memori (diatur di `phpunit.xml`), sehingga tidak menyentuh database MySQL aplikasi.

## Struktur kode yang relevan

- `app/Enums`: `CourseStatus` dan `RegistrationStatus` (Enum PHP)
- `app/Models`: `Category`, `Course`, `Registration` beserta relasi Eloquent
- `app/Http/Requests`: validasi dengan Form Request dan pesan bahasa Indonesia
- `app/Http/Controllers`: controller landing page, pendaftaran, dan `Admin/*`
- `app/Mail`: email konfirmasi pendaftaran
- `resources/views/components`: komponen dan layout Blade yang dipakai ulang
- `database/migrations` dan `database/seeders`
- `docs/analisis-perancangan.md`: kebutuhan fungsional, use case diagram, dan ERD

## Catatan

- File ekspor CSV memakai koma sebagai pemisah. Di Excel dengan pengaturan regional Indonesia, buka lewat menu Data > From Text/CSV dan pilih delimiter Comma.
- Zona waktu aplikasi diatur ke Asia/Jakarta.

## Yang belum dikerjakan

- Halaman blog atau artikel (fitur bonus): belum dikerjakan karena prioritas diberikan pada fitur wajib dan bonus lainnya.
- Hosting online (fitur bonus): belum dikerjakan. Aplikasi dijalankan secara lokal, dan demo berupa video.
# Analisis dan Perancangan: Website Kelas Online

## 1. Latar belakang dan ruang lingkup

Sebuah lembaga pelatihan teknologi membutuhkan website sederhana untuk menampilkan kelas online dan mengelola data pendaftarnya. Sistem terdiri dari dua bagian:

1. **Landing Page** untuk pengunjung: melihat kelas dan mendaftar.
2. **Dashboard Admin** untuk pengelola: mengelola kategori, kelas, dan pendaftar.

Di luar ruang lingkup: pembayaran, akun pengunjung, pembelajaran daring (video/materi), dan halaman blog.

## 2. Aktor

| Aktor | Deskripsi |
|---|---|
| Pengunjung | Siapa saja yang membuka Landing Page, tidak perlu login. |
| Admin | Pengelola yang login ke Dashboard Admin. |

## 3. Kebutuhan fungsional

### Pengunjung (Landing Page)

| ID | Kebutuhan |
|---|---|
| FR-01 | Sistem menampilkan hero dan informasi kontak. |
| FR-02 | Sistem menampilkan daftar kelas yang berstatus published saja. |
| FR-03 | Pengunjung dapat memfilter kelas berdasarkan kategori. |
| FR-04 | Pengunjung dapat mencari kelas berdasarkan judul atau instruktur. |
| FR-05 | Daftar kelas ditampilkan dengan pagination. |
| FR-06 | Pengunjung dapat melihat detail kelas (gambar, kategori, instruktur, harga, deskripsi). |
| FR-07 | Pengunjung dapat mendaftar ke sebuah kelas dengan mengisi nama, email, dan nomor telepon. |
| FR-08 | Sistem menolak pendaftaran jika email yang sama sudah terdaftar di kelas yang sama. |
| FR-09 | Sistem mengirim email konfirmasi setelah pendaftaran berhasil (bonus). |

### Admin (Dashboard)

| ID | Kebutuhan |
|---|---|
| FR-10 | Admin dapat login dengan email dan password. |
| FR-11 | Admin dapat logout. |
| FR-12 | Dashboard hanya dapat diakses setelah login. |
| FR-13 | Dashboard menampilkan jumlah kelas, jumlah pendaftar, dan 5 pendaftar terbaru. |
| FR-14 | Admin dapat menambah, melihat, mengubah, dan menghapus kategori. |
| FR-15 | Admin dapat menambah, melihat, mengubah, dan menghapus kelas (judul, deskripsi, kategori, instruktur, harga atau gratis, gambar, status draft atau published). |
| FR-16 | Daftar kelas di dashboard mendukung pencarian, filter kategori, dan pagination. |
| FR-17 | Admin dapat melihat daftar pendaftar, termasuk per kelas, dengan pencarian, filter status, dan pagination. |
| FR-18 | Admin dapat mengubah status pendaftar menjadi pending, diterima, atau ditolak. |
| FR-19 | Admin dapat mengekspor data pendaftar ke CSV sesuai filter yang aktif (bonus). |

## 4. Kebutuhan non-fungsional

| ID | Kebutuhan |
|---|---|
| NFR-01 | Tampilan responsif di HP dan komputer. |
| NFR-02 | Aplikasi dapat dipasang dengan `php artisan migrate --seed` (termasuk akun admin). |
| NFR-03 | Validasi input memakai Form Request dengan pesan error yang jelas. |
| NFR-04 | Gambar kelas disimpan dengan Storage Laravel. |
| NFR-05 | Halaman admin dilindungi autentikasi, dan formulir dilindungi token CSRF. |
| NFR-06 | Status kelas dan status pendaftar memakai Enum PHP. |

## 5. Aturan bisnis

1. Hanya kelas berstatus *published* yang tampil di Landing Page; kelas draft menghasilkan halaman 404.
2. Satu kategori memiliki banyak kelas; satu kelas milik satu kategori.
3. Satu email hanya boleh mendaftar sekali per kelas (dijaga oleh validasi dan unique index `course_id + email`), tetapi boleh mendaftar di kelas lain.
4. Status pendaftar awal adalah *pending*.
5. Kategori yang masih memiliki kelas tidak dapat dihapus.
6. Harga 0 ditampilkan sebagai "Gratis".
7. Menghapus kelas ikut menghapus pendaftarnya dan file gambarnya.

## 6. Use case diagram

```mermaid
flowchart LR
    P(["Pengunjung"])
    A(["Admin"])

    subgraph LP["Landing Page"]
        U1(["Melihat daftar kelas"])
        U2(["Mencari dan memfilter kelas"])
        U3(["Melihat detail kelas"])
        U4(["Mendaftar kelas"])
        U5(["Menerima email konfirmasi"])
    end

    subgraph DA["Dashboard Admin"]
        U6(["Login dan logout"])
        U7(["Melihat ringkasan dashboard"])
        U8(["Kelola kategori"])
        U9(["Kelola kelas"])
        U10(["Kelola pendaftar dan ubah status"])
        U11(["Ekspor pendaftar ke CSV"])
    end

    P --- U1
    P --- U2
    P --- U3
    P --- U4
    U4 -. include .-> U5

    A --- U6
    A --- U7
    A --- U8
    A --- U9
    A --- U10
    A --- U11
```

Semua use case Dashboard Admin (selain login) mensyaratkan Admin sudah login.

## 7. Deskripsi use case utama

**Mendaftar kelas**

| Item | Keterangan |
|---|---|
| Aktor | Pengunjung |
| Prasyarat | Kelas berstatus published |
| Alur utama | 1. Pengunjung membuka detail kelas. 2. Mengisi nama, email, dan telepon. 3. Sistem memvalidasi input. 4. Sistem menyimpan pendaftaran dengan status pending. 5. Sistem mengirim email konfirmasi dan menampilkan pesan berhasil. |
| Alur alternatif | Input tidak valid atau email sudah terdaftar di kelas tersebut: sistem menampilkan pesan error dan data tidak disimpan. |

**Mengubah status pendaftar**

| Item | Keterangan |
|---|---|
| Aktor | Admin |
| Prasyarat | Admin sudah login dan data pendaftar ada |
| Alur utama | 1. Admin membuka menu Pendaftar. 2. Mencari atau memfilter pendaftar. 3. Memilih status baru (pending, diterima, atau ditolak). 4. Sistem memvalidasi dan menyimpan, lalu menampilkan pesan berhasil. |

## 8. ERD

```mermaid
erDiagram
    CATEGORIES ||--o{ COURSES : "memiliki"
    COURSES ||--o{ REGISTRATIONS : "memiliki"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug UK
    }
    COURSES {
        bigint id PK
        bigint category_id FK
        string title
        string slug UK
        text description
        string instructor
        int price
        string image
        string status
    }
    REGISTRATIONS {
        bigint id PK
        bigint course_id FK
        string name
        string email
        string phone
        string status
    }
```

Tabel `USERS` menyimpan akun admin dan tidak berelasi dengan tabel lain. Pada tabel `REGISTRATIONS` terdapat unique index gabungan (`course_id`, `email`).

## 9. Kamus data

**categories**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint, PK | |
| name | varchar(255) | Nama kategori |
| slug | varchar(255), unik | Dipakai untuk filter di URL |
| created_at, updated_at | timestamp | |

**courses**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint, PK | |
| category_id | bigint, FK ke categories | Cascade on delete |
| title | varchar(255) | Judul kelas |
| slug | varchar(255), unik | Dipakai untuk URL detail |
| description | text | |
| instructor | varchar(255) | |
| price | int unsigned | 0 berarti gratis |
| image | varchar(255), nullable | Path file di disk public |
| status | varchar(255) | `draft` atau `published` (Enum CourseStatus) |
| created_at, updated_at | timestamp | |

**registrations**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint, PK | |
| course_id | bigint, FK ke courses | Cascade on delete |
| name | varchar(255) | |
| email | varchar(255) | Unik bersama course_id |
| phone | varchar(20) | |
| status | varchar(255) | `pending`, `accepted`, atau `rejected` (Enum RegistrationStatus) |
| created_at, updated_at | timestamp | |

**users**: tabel bawaan Laravel (id, name, email, password, dan seterusnya) untuk akun admin.
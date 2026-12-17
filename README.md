# CleanCare — Property Cleaning & Maintenance Service Platform

CleanCare adalah aplikasi web untuk mengelola layanan kebersihan dan perawatan properti. Platform ini menghubungkan pelanggan dengan admin dan petugas dalam satu alur layanan, mulai dari melihat katalog, membuat pemesanan, verifikasi, penugasan petugas, pelaksanaan pekerjaan, pembayaran, hingga pemberian rating dan ulasan.

Proyek ini dikembangkan sebagai **Proyek Ujian Akhir Semester (UAS)** menggunakan Laravel.

## Fitur Utama

- **Katalog layanan publik** — Guest dapat melihat kategori dan daftar layanan yang tersedia.
- **Autentikasi dan hak akses** — Register, login, logout, serta pembatasan akses berdasarkan role.
- **Manajemen master data** — Admin mengelola role, pengguna, jenis properti, kategori layanan, dan layanan.
- **Pemesanan layanan** — Pelanggan mengelola alamat dan membuat pemesanan berdasarkan layanan yang tersedia.
- **Verifikasi pemesanan** — Admin memeriksa dan memproses permintaan pemesanan.
- **Pembayaran** — Pelanggan mengunggah bukti pembayaran dan admin melakukan verifikasi. Jika bukti ditolak, pelanggan dapat mengirim ulang setelah memperbaiki bukti.
- **Penugasan petugas** — Admin menetapkan petugas untuk pemesanan yang pembayarannya telah lunas.
- **Pelaksanaan pekerjaan** — Petugas merespons penugasan, memperbarui tahapan pekerjaan, dan mengunggah dokumentasi foto sebelum/sesudah.
- **Rating dan ulasan** — Pelanggan dapat memberikan penilaian setelah pekerjaan selesai.
- **Laporan operasional** — Admin dapat melihat laporan pendapatan, layanan terpopuler, produktivitas petugas, dan rekapitulasi pemesanan.

## Peran Pengguna

| Peran | Hak akses dan tanggung jawab |
|---|---|
| Guest | Melihat landing page dan katalog layanan, melakukan registrasi, serta login. |
| Pelanggan | Mengelola profil dan alamat, membuat serta memantau pemesanan, mengunggah bukti pembayaran, dan memberikan rating/ulasan. |
| Admin | Mengelola master data dan pengguna, memverifikasi pemesanan dan pembayaran, menugaskan petugas, serta mengakses laporan. |
| Petugas | Melihat penugasan, merespons pekerjaan, memperbarui progres pelaksanaan, dan mengunggah dokumentasi pekerjaan. |

## Matriks Hak Akses (RBAC)

Matriks berikut mengikuti format Lampiran A pada dokumen tugas UAS. Kode hak akses:

- **C** — Create (tambah)
- **R** — Read (lihat)
- **U** — Update (ubah)
- **D** — Delete (hapus)
- **–** — Tidak memiliki akses

Keterangan **(miliknya)** berarti Pelanggan hanya dapat mengakses data pemesanannya sendiri, sedangkan Petugas hanya dapat mengakses penugasan dan pekerjaan yang diberikan kepadanya. Hak akses diterapkan di sisi server melalui middleware `auth`, `role`, dan permission `can`; bukan hanya dengan menyembunyikan menu pada tampilan.

| Fitur / Modul | Guest | Pelanggan | Petugas | Admin |
|---|:---:|:---:|:---:|:---:|
| **M1 – Role dan hak akses** | – | – | – | CRUD |
| **M2 – Pengguna / akun** | – | – | – | CRUD |
| **M3 – Jenis properti** | – | R | R (konteks tugas) | CRUD |
| **M4 – Kategori layanan** | R | R | R (konteks tugas) | CRUD |
| **M5 – Layanan** | R | R | R (konteks tugas) | CRUD |
| **T1 – Pemesanan** | – | CR (miliknya), R | R (penugasan terkait) | R |
| **T2 – Verifikasi pemesanan** | – | R (miliknya) | – | CR |
| **T3 – Penugasan petugas** | – | R (miliknya) | R (miliknya) | CR |
| **T4 – Pelaksanaan pekerjaan** | – | R (miliknya) | R/U (miliknya) | R |
| **T5 – Pembayaran** | – | CR (miliknya), R | – | CRU |
| **T6 – Rating dan ulasan** | – | CR (miliknya) | – | – |
| **R1 – Laporan pendapatan** | – | – | – | R |
| **R2 – Laporan layanan terpopuler** | – | – | – | R |
| **R3 – Laporan produktivitas petugas** | – | – | – | R |
| **R4 – Rekapitulasi pemesanan** | – | – | – | R |

**Catatan implementasi:** Guest hanya dapat membaca katalog publik. Pelanggan dapat membuat pemesanan dan pembayaran serta membaca status miliknya. Petugas dapat membaca penugasan miliknya dan memperbarui tahapan pelaksanaan. Admin mengelola data master, memproses verifikasi, membuat penugasan, dan membaca laporan. Operasi yang tidak disediakan oleh route/controller tidak dianggap sebagai hak akses meskipun suatu role dapat membaca data terkait.

## Modul Sistem

### Master Data

| Kode | Modul | Deskripsi |
|---|---|---|
| M1 | Role | Pengelolaan role dan hak akses pengguna. |
| M2 | User | Pengelolaan akun pengguna dan status akun. |
| M3 | Jenis Properti | Pengelolaan jenis properti yang dilayani. |
| M4 | Kategori Layanan | Pengelolaan kategori layanan kebersihan. |
| M5 | Layanan | Pengelolaan informasi, harga, durasi, gambar, dan cakupan jenis properti untuk setiap layanan. |

### Transaksi dan Operasional

| Kode | Modul | Deskripsi |
|---|---|---|
| T1 | Pemesanan | Pelanggan membuat pemesanan beserta detail layanan dan alamat properti. |
| T2 | Verifikasi Pemesanan | Admin memeriksa dan memberikan keputusan atas pemesanan. |
| T3 | Pembayaran | Pelanggan mengirim bukti pembayaran dan admin memverifikasi pembayaran. |
| T4 | Penugasan Petugas | Admin menetapkan petugas setelah pembayaran dinyatakan lunas. |
| T5 | Pelaksanaan Pekerjaan | Petugas merespons penugasan, menjalankan pekerjaan, memperbarui status, dan mengunggah dokumentasi. |
| T6 | Rating dan Ulasan | Pelanggan memberikan penilaian terhadap layanan yang telah diselesaikan. |

### Laporan

- **R1 — Laporan Pendapatan**
- **R2 — Laporan Layanan Terpopuler**
- **R3 — Laporan Produktivitas Petugas**
- **R4 — Rekapitulasi Pemesanan**

## Alur Bisnis

1. Guest melihat katalog layanan yang tersedia.
2. Pelanggan melakukan registrasi atau login, melengkapi profil dan alamat properti.
3. Pelanggan memilih layanan dan membuat pemesanan.
4. Admin memeriksa pemesanan dan melakukan verifikasi.
5. Pelanggan mengunggah bukti pembayaran.
6. Admin memverifikasi pembayaran. Jika ditolak, pelanggan memperbaiki dan mengirim ulang bukti pembayaran.
7. Setelah pembayaran dinyatakan lunas, admin menugaskan petugas.
8. Petugas merespons penugasan dan menjalankan pekerjaan sesuai tahapan yang tersedia.
9. Petugas mengunggah dokumentasi pekerjaan sebagai catatan pelaksanaan.
10. Setelah pekerjaan selesai, pelanggan dapat memberikan rating dan ulasan.
11. Admin memantau aktivitas melalui laporan operasional.

## Teknologi

| Teknologi | Keterangan |
|---|---|
| PHP | ^8.3 |
| Laravel | ^13.17 |
| Database | PostgreSQL |
| Frontend | Blade |
| Build tool | Vite |
| CSS | Tailwind CSS 4 |
| Testing | Pest |

## Persyaratan Sistem

- PHP 8.3 atau versi yang memenuhi constraint proyek.
- Composer.
- Node.js dan npm.
- PostgreSQL.
- Git.

## Instalasi dan Menjalankan Aplikasi

### 1. Clone repository

```bash
git clone https://github.com/RamaMiqdadFadhilul/UASPPLW.git
cd UASPPLW
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Siapkan file environment

Linux/macOS/Git Bash:

```bash
cp .env.example .env
```

Windows Command Prompt:

```bat
copy .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi database

Buat database PostgreSQL, misalnya `cleancare`, lalu sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=cleancare
DB_USERNAME=postgres
DB_PASSWORD=password_postgres
```

Sesuaikan nama database, username, dan password dengan konfigurasi PostgreSQL lokal.

### 5. Jalankan migration dan seeder

```bash
php artisan migrate --seed
php artisan storage:link
```

### 6. Jalankan aplikasi

```bash
php artisan serve
```

Pada terminal terpisah:

```bash
npm run dev
```

Buka URL lokal yang ditampilkan Laravel, umumnya http://127.0.0.1:8000.

## Akun Demo

Seeder akun demo dijalankan hanya pada environment `local` atau `testing`.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@cleancare.test` | `CleanCare123!` |
| Pelanggan | `pelanggan@cleancare.test` | `CleanCare123!` |
| Petugas | `petugas@cleancare.test` | `CleanCare123!` |

> Akun di atas ditujukan untuk pengembangan dan demonstrasi lokal. Jangan gunakan kredensial demo pada produksi.

## Struktur Direktori

```text
UASPPLW/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Petugas/
│   │   │   └── controller bersama (Auth, Pemesanan, Pembayaran, dll.)
│   │   └── Middleware/
│   │       └── CheckRole.php
│   └── Models/
│       └── Concerns/
│           └── HasNamedPrimaryKey.php
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── tests/
├── .env.example
├── composer.json
└── package.json
```

## Konvensi Database dan Akses Role

- Primary key tabel aplikasi menggunakan nama eksplisit, misalnya `users.id_user`, `roles.id_role`, `pemesanan.id_pemesanan`, dan `jenis_properti.id_jenis_properti`.
- Foreign key memakai nama relasi, misalnya `role_id`, `pelanggan_id`, `pemesanan_id`, dan `jenis_properti_id`; constraint menunjuk ke primary key yang sesuai.
- Model Eloquent menetapkan `$primaryKey` serta foreign/owner key relasi secara eksplisit.
- Middleware `CheckRole` didaftarkan dengan alias `role` di `bootstrap/app.php` dan digunakan bersama middleware izin (`can`) pada route admin, petugas, dan pelanggan.
- Setiap modul CRUD master data menggunakan `_form.blade.php`, `create.blade.php`, `edit.blade.php`, dan `index.blade.php`.

### Reset database setelah perubahan struktur

Jika database lokal boleh dikosongkan, jalankan dari root proyek. Perintah ini menghapus seluruh tabel dan data pada database yang dikonfigurasi di `.env`, lalu menjalankan ulang migration dan seeder:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
```

Pastikan `.env` menunjuk ke database pengembangan CleanCare, bukan database lain yang masih menyimpan data penting.

## Pengujian

Jalankan automated test:

```bash
php artisan test
```

Gunakan database khusus testing dan pastikan konfigurasi tidak mengarah ke database berisi data penting.

## Anggota Kelompok

| Nama | NIM | Peran | Master / Transaksi | Bagian yang Dikerjakan |
| :--- | :---: | :---: | :---: | :--- |
| Nurzavi Ananda Putra | 434251131 | Anggota 1 | M4, M5, T3, T4 | Layouting Dashboard Admin |
| Rakhmat Faiz Fathoha Ramsya | 434251134 | Anggota 2 | M1, T1, T5 | Laporan, Login |
| Rama Miqdad Fadhilul Umam | 434251135 | Anggota 3 | M2, T2 | Repository Github, Review Pull Request, Docker Deploy, Layouting Guest, User & Petugas, Readme, Review dan Revisi Pengerjaan |
| Zayyan Ahmad Dzaki Wibowo | 434251145 | Anggota 4 | M3, T6 | ERD, Seeder Akun, RBAC |

---

**CleanCare — Proyek UAS Laravel**

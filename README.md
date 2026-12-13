# CleanCare — Property Cleaning & Maintenance Service Platform

CleanCare adalah aplikasi web untuk mengelola layanan kebersihan dan perawatan properti. Platform ini menghubungkan pelanggan dengan admin dan petugas dalam satu alur layanan, mulai dari melihat katalog, membuat pemesanan, verifikasi, penugasan petugas, pelaksanaan pekerjaan, pembayaran, hingga pemberian rating dan ulasan.

Proyek ini dikembangkan sebagai **Proyek Ujian Akhir Semester (UAS)** menggunakan Laravel.

## Fitur Utama

- **Katalog layanan publik** — Guest dapat melihat kategori dan daftar layanan yang tersedia.
- **Autentikasi dan hak akses** — Register, login, logout, serta pembatasan akses berdasarkan role.
- **Manajemen master data** — Admin mengelola role, pengguna, jenis properti, kategori layanan, dan layanan.
- **Pemesanan layanan** — Pelanggan mengelola alamat dan membuat pemesanan berdasarkan layanan yang tersedia.
- **Verifikasi pemesanan** — Admin memeriksa dan memproses permintaan pemesanan.
- **Penugasan petugas** — Admin menetapkan petugas untuk menangani pemesanan.
- **Pelaksanaan pekerjaan** — Petugas merespons penugasan, memperbarui tahapan pekerjaan, dan mengunggah dokumentasi foto sebelum/sesudah.
- **Pembayaran** — Pelanggan mengunggah bukti pembayaran dan admin melakukan verifikasi.
- **Rating dan ulasan** — Pelanggan dapat memberikan penilaian setelah pekerjaan selesai.
- **Laporan operasional** — Admin dapat melihat laporan pendapatan, layanan terpopuler, produktivitas petugas, dan rekapitulasi pemesanan.

## Peran Pengguna

| Peran | Hak akses dan tanggung jawab |
|---|---|
| Guest | Melihat landing page dan katalog layanan, melakukan registrasi, serta login. |
| Pelanggan | Mengelola profil dan alamat, membuat serta memantau pemesanan, mengunggah bukti pembayaran, dan memberikan rating/ulasan. |
| Admin | Mengelola master data dan pengguna, memverifikasi pemesanan dan pembayaran, menugaskan petugas, serta mengakses laporan. |
| Petugas | Melihat penugasan, merespons pekerjaan, memperbarui progres pelaksanaan, dan mengunggah dokumentasi pekerjaan. |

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
| T3 | Penugasan Petugas | Admin menetapkan petugas untuk pemesanan yang diproses. |
| T4 | Pelaksanaan Pekerjaan | Petugas merespons penugasan, menjalankan pekerjaan, memperbarui status, dan mengunggah dokumentasi. |
| T5 | Pembayaran | Pelanggan mengirim bukti pembayaran dan admin memverifikasi pembayaran. |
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
5. Admin menugaskan petugas untuk pemesanan yang telah diproses.
6. Petugas merespons penugasan dan menjalankan pekerjaan sesuai tahapan yang tersedia.
7. Petugas mengunggah dokumentasi pekerjaan sebagai catatan pelaksanaan.
8. Pelanggan mengunggah bukti pembayaran, kemudian admin memverifikasinya.
9. Setelah pekerjaan selesai, pelanggan dapat memberikan rating dan ulasan.
10. Admin memantau aktivitas melalui laporan operasional.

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

Pastikan perangkat pengembangan telah memiliki:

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

Perintah tersebut membuat struktur tabel dan mengisi data awal seperti role, akun demo, kategori layanan, jenis properti, serta data layanan.

### 6. Jalankan aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Jalankan Vite pada terminal terpisah:

```bash
npm run dev
```

Buka URL lokal yang ditampilkan oleh Laravel Development Server, umumnya http://127.0.0.1:8000.

## Akun Demo

Seeder akun demo dijalankan hanya pada environment `local` atau `testing`.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@cleancare.test` | `CleanCare123!` |
| Pelanggan | `pelanggan@cleancare.test` | `CleanCare123!` |
| Petugas | `petugas@cleancare.test` | `CleanCare123!` |

> Akun di atas ditujukan untuk kebutuhan pengembangan dan demonstrasi lokal. Jangan gunakan kredensial demo pada lingkungan produksi.

## Struktur Direktori

Gambaran struktur utama proyek:

```text
UASPPLW/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/
│       ├── pelanggan/
│       ├── petugas/
│       ├── auth/
│       └── layouts/
├── routes/
│   └── web.php
├── tests/
├── .env.example
├── composer.json
└── package.json
```

## Pengujian

Jalankan seluruh automated test menggunakan:

```bash
php artisan test
```

Gunakan database khusus testing dan pastikan konfigurasi pengujian tidak mengarah ke database yang berisi data penting.

## Anggota Kelompok

| Nama | NIM | Peran |
|---|---|---|
| Nurzavi Ananda Putra | 434251131 | Anggota 1 |
| Rakhmat Faiz Fathoha Ramsya | 434251134 | Anggota 2 |
| Rama Miqdad Fadhilul Umam | 434251135 | Anggota 3 |
| Zayyan Ahmad Dzaki Wibowo | 434251145 | Anggota 4 |

## Catatan Pengembangan

- Route aplikasi didefinisikan pada `routes/web.php`.
- Pengelompokan route menggunakan middleware autentikasi dan ability/permission sesuai role.
- Struktur database dikelola melalui Laravel migrations.
- Data awal dikelola melalui `DatabaseSeeder` dan seeder khusus setiap master data.
- File dokumentasi pekerjaan dan bukti pembayaran menggunakan mekanisme penyimpanan file Laravel.

---

**CleanCare — Proyek UAS Laravel**

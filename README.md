# CleanCare

CleanCare adalah aplikasi layanan kebersihan dan perawatan properti. Aplikasi membantu pelanggan memilih layanan, membuat pemesanan, memantau proses pengerjaan, mengunggah pembayaran, dan memberikan ulasan. Admin mengelola data dan alur operasional, sedangkan petugas menangani pekerjaan yang ditugaskan.

## Teknologi

- Laravel 13
- PHP 8.3 atau lebih baru (sesuai constraint `composer.json`)
- PostgreSQL
- Blade
- Vite

## Peran Pengguna

| Peran | Tanggung jawab utama |
|---|---|
| Guest | Melihat landing page dan katalog layanan, login, serta registrasi |
| Pelanggan | Mengelola profil/alamat, membuat pemesanan, mengunggah pembayaran, dan memberi ulasan |
| Admin | Mengelola master data dan pengguna, memverifikasi pemesanan/pembayaran, menugaskan petugas, serta melihat laporan |
| Petugas | Merespons penugasan, menjalankan pekerjaan, dan mengunggah dokumentasi sebelum/sesudah |

## Struktur View Blade

View dikelompokkan berdasarkan area akses agar mudah ditemukan dan dipelihara:

```text
resources/views/
├── admin/
│   ├── dashboard.blade.php
│   ├── master/
│   │   ├── jenis-properti/
│   │   ├── kategori-layanan/
│   │   ├── layanan/
│   │   ├── roles/
│   │   └── users/
│   ├── laporan/
│   └── transaksi/
│       ├── penugasan/
│       ├── verifikasi-pemesanan/
│       └── verifikasi-pembayaran/
├── pelanggan/
│   ├── dashboard.blade.php
│   ├── pemesanan/
│   └── rating-ulasan/
├── petugas/
│   ├── dashboard.blade.php
│   └── pekerjaan/
├── shared/
│   └── account/
├── auth/
├── layouts/
├── landing.blade.php
└── welcome.blade.php
```

**Konvensi penamaan dan penulisan:**
- Gunakan nama folder `kebab-case` dan nama file Blade sesuai fungsi: `index.blade.php`, `create.blade.php`, `edit.blade.php`, dan `show.blade.php`.
- View admin, pelanggan, dan petugas ditempatkan di folder role masing-masing.
- Komponen/partial form menggunakan awalan underscore, misalnya `_form.blade.php`, dan dipanggil dengan namespace view lengkap.
- Layout bersama ditempatkan di `layouts/`; view tidak mengulang kerangka HTML global jika dapat menggunakan layout.
- Nama route tidak diubah oleh pemindahan view. Controller hanya diarahkan ke namespace view yang baru.

## Master Data

- Role
- User
- Jenis Properti
- Kategori Layanan
- Layanan

Relasi layanan dan jenis properti disimpan pada tabel pivot `layanan_jenis_properti`.

## Transaksi dan Alur Operasional

1. Pemesanan pelanggan: header `pemesanan` dan detail `detail_pemesanan` disimpan dalam transaksi database.
2. Verifikasi pemesanan oleh admin.
3. Penugasan petugas oleh admin.
4. Pelaksanaan pekerjaan oleh petugas, termasuk dokumentasi foto sebelum dan sesudah.
5. Pembayaran pelanggan dan verifikasi pembayaran oleh admin.
6. Rating dan ulasan setelah pekerjaan selesai.

## Laporan

- Laporan pendapatan.
- Laporan layanan terpopuler.
- Laporan produktivitas petugas.
- Rekapitulasi pemesanan.

## Persyaratan

- PHP sesuai batasan versi pada `composer.json`.
- Composer.
- Node.js dan npm.
- PostgreSQL.

## Instalasi dan Menjalankan Aplikasi

1. Clone repository:

   ```bash
   git clone https://github.com/RamaMiqdadFadhilul/UASPPLW.git
   cd UASPPLW
   ```

2. Install dependency PHP dan JavaScript:

   ```bash
   composer install
   npm install
   ```

3. Siapkan environment:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Pada Windows Command Prompt, gunakan `copy .env.example .env`.

4. Atur koneksi PostgreSQL pada `.env`:

   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=cleancare
   DB_USERNAME=postgres
   DB_PASSWORD=password_postgres
   ```

   Buat database `cleancare` terlebih dahulu dan sesuaikan username/password dengan konfigurasi lokal.

5. Jalankan migration dan seeder:

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

6. Jalankan aplikasi dan Vite pada dua terminal:

   ```bash
   php artisan serve
   ```

   ```bash
   npm run dev
   ```

7. Buka alamat yang ditampilkan oleh `php artisan serve` pada browser.

## Akun Demo Seeder

Seeder akun demo hanya membuat akun pada environment `local` atau `testing`.

| Peran | Email | Password |
|---|---|---|
| Admin | admin@cleancare.test | CleanCare123! |
| Pelanggan | pelanggan@cleancare.test | CleanCare123! |
| Petugas | petugas@cleancare.test | CleanCare123! |

Ganti password demo sebelum aplikasi digunakan di lingkungan publik.

## Pengujian

Jalankan test suite:

```bash
php artisan test
```

Pastikan environment testing menggunakan database pengujian terpisah. Jangan menjalankan test dengan konfigurasi database produksi.

## Anggota Kelompok

Lengkapi nama anggota dan tanggung jawab sesuai pembagian kerja kelompok.

| Nama | Tanggung jawab |
|---|---|
| Isi nama anggota 1 | Isi tanggung jawab |
| Isi nama anggota 2 | Isi tanggung jawab |
| Isi nama anggota 3 | Isi tanggung jawab |

## ERD

Dokumentasi ERD perlu dilampirkan oleh tim berdasarkan skema database hasil migration terkini. Pastikan diagram mencakup tabel master, pemesanan dan detailnya, verifikasi, pembayaran, penugasan, pekerjaan, dokumentasi, serta relasi pendukung.

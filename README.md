# Setup Project

Panduan instalasi dan alur kerja Git untuk menjalankan proyek Laravel ini secara lokal.

---

## Instalasi & Menjalankan Aplikasi

### 1. Clone Repository
```bash
git clone https://github.com/RamaMiqdadFadhilul/UASPPLW.git
cd UASPPLW
```

### 2. Install Dependensi Projek
```bash
composer install
```

### 3. Salin File Environment dan Generate App Key
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Atur Koneksi PostgreSQL di `.env`
Sesuaikan konfigurasi database pada file `.env` seperti contoh berikut:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nama_database
DB_USERNAME=username_postgres
DB_PASSWORD=password_postgres
```

### 5. Migrasi, Seeder, dan Symlink Storage
```bash
php artisan migrate --seed
php artisan storage:link
```

### 6. Jalankan Server Development
```bash
php artisan serve
```

---

## Alur Kerja Git (Git Workflow)

### 1. Mulai Pengerjaan
Pastikan berada di branch `main` dan ambil pembaruan terbaru sebelum membuat branch baru:
```bash
git switch main
git pull origin main
git switch -c nama-branch-kalian
```

Cek branch aktif saat ini:
```bash
git branch
```

### 2. Simpan & Push Perubahan
Setelah selesai ngoding:
```bash
git add .
git commit -m "deskripsi pekerjaan kalian"
git push origin nama-branch-kalian
```
# Setup

# 1. Clone repository
git clone https://github.com/RamaMiqdadFadhilul/UASPPLW.git
cd uaspplw

# 2. Install dependensi backend & frontend
composer install

# 3. Salin file environment dan generate app key
cp .env.example .env
php artisan key:generate

# 4. Atur koneksi PostgreSQL di.env:
DB_CONNECTION=pgsql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 5. migrasi, seeder, dan symlink storage:
php artisan migrate --seed
php artisan storage:link

# 5. Jalankan server development (Laravel)
php artisan serve


# mulai pengerjaan
git main
git pull origin main

git switch -c nama-branch

buat ngecek
git branch

# ketika udah selesai kodong
git add .
git commit -m "deskripsi pekerjaan kalian"
git push origin nama branch kalian
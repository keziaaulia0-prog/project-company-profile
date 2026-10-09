# Setup Website Company Profile Laundry (Laravel)

1. Buat project Laravel baru:
   composer create-project laravel/laravel laundry
   cd laundry

2. Copy semua folder dari paket ini ke dalam project (timpa kalau ditanya):
   app/, database/, public/, resources/, routes/

3. Atur database di file .env (contoh MySQL):
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_laundry
   DB_USERNAME=root
   DB_PASSWORD=
   (buat dulu database db_laundry di MySQL)

4. Install Bootstrap lewat NPM (tanpa CDN):
   npm install
   npm install bootstrap @popperjs/core

5. Migrasi + seeder:
   php artisan migrate:fresh --seed

6. Jalankan (dua terminal):
   npm run dev
   php artisan serve

7. Buka http://127.0.0.1:8000
   Untuk build produksi: npm run build

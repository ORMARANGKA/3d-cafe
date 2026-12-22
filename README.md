# 3d Caffe

Repository proyek **3d Caffe** (migrasi, model Eloquent, seeder, dan pengembangan aplikasi).

## Stack

- Laravel
- PHP
- MySQL
- Blade
- Vite
- Tailwind CSS

## Setup Lokal

1. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database MySQL:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

2. Instal dependensi PHP dan Node.js:
   ```bash
   composer install
   npm install
   ```

3. Jalankan migrasi dan seeder bila diperlukan:
   ```bash
   php artisan migrate --seed
   ```

4. Jalankan asset Vite dan aplikasi Laravel:
   ```bash
   npm run dev
   php artisan serve
   ```

Untuk membuat asset produksi:

```bash
npm run build
```

# Toba Kuliner

Direktori kuliner dan pemetaan etnogastronomi kawasan Danau Toba yang dilengkapi klasifikasi status kehalalan (`halal`, `halal_friendly`, `non_halal`), label **Kuliner Otentik Batak**, ulasan berbobot warga lokal (`1.5x`) dan wisatawan (`1.0x`), peta interaktif dengan navigasi rute A→B, penyusun rencana kunjungan (*itinerary*), Portal Mitra UMKM, serta Panel Kurator Admin.

## Persyaratan Sistem

- PHP `^8.3`
- Composer
- Node.js & npm
- SQLite (bawaan `.env.example`) atau MySQL/MariaDB

## Panduan Instalasi Singkat

1. **Instal dependensi PHP & JavaScript**

   ```bash
   composer install
   npm install
   ```

2. **Siapkan berkas lingkungan & kunci aplikasi**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   > Catatan: Secara bawaan `.env.example` menggunakan `DB_CONNECTION=sqlite`. Pastikan berkas `database/database.sqlite` tersedia jika memakai SQLite, atau sesuaikan konfigurasi `DB_*` jika memakai MySQL.

3. **Jalankan migrasi, seeder data awal, dan tautan storage**

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

4. **Bangun aset front-end & jalankan server lokal**

   ```bash
   npm run build
   php artisan serve
   ```

   Atau untuk mode pengembangan:

   ```bash
   composer run dev
   ```

   Aplikasi dapat diakses melalui `http://localhost:8000`.

5. **Menjalankan pengujian**

   ```bash
   php artisan test
   ```

## Daftar Akun Demo (`DatabaseSeeder`)

Seluruh akun demo hasil `php artisan db:seed` menggunakan kata sandi **`password123`**:

| Peran | Nama | Email | Password | Keterangan | URL Masuk |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Admin (Kurator)** | Ir. Togar Simanjuntak (Kurator) | `admin@tobakuliner.id` | `password123` | `role: admin`, `tipe_penilai: lokal` | `/admin/masuk` |
| **UMKM (Mitra)** | Ompu David Marbun | `mitra@tobakuliner.id` | `password123` | `role: umkm`, pemilik 10 toko seed | `/mitra/masuk` |
| **User (Warga Lokal)** | Binsar Situmorang | `lokal@tobakuliner.id` | `password123` | `role: wisatawan`, `tipe_penilai: lokal` (bobot ulasan 1.5x) | `/masuk` |
| **User (Wisatawan)** | Sarah Siregar | `wisatawan@tobakuliner.id` | `password123` | `role: wisatawan`, `tipe_penilai: wisatawan` (bobot ulasan 1.0x) | `/masuk` |

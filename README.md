# Rotiku — Backend

Backend Laravel untuk aplikasi penjualan roti/kue online, dikembangkan sebagai
Tugas Praktik Demonstrasi (TPD) Skema Sertifikasi Junior Mobile Programmer BNSP
(SKM/0317/00010/2/2019/19). Lihat `docs/Product_Requirements_Document.md` untuk
requirement lengkap.

Backend ini punya dua sisi:

1. **REST API** — dikonsumsi oleh aplikasi mobile Flutter (`rotiku-mobile`),
   khusus untuk pelanggan (auth via Laravel Sanctum, token-based).
2. **Dashboard Admin** — dibangun dengan Laravel Filament di `/admin`, dipakai
   admin toko untuk kelola produk dan memantau pesanan beserta lokasi
   pengiriman pelanggan (auth via session, guard terpisah dari Sanctum).

## Tech Stack

- Laravel 13 (PHP 8.3+)
- MariaDB / MySQL
- Laravel Sanctum (auth API mobile)
- Laravel Filament 4 (dashboard admin)

## Requirement

- PHP >= 8.3 dengan ekstensi `pdo_mysql`
- Composer 2.x
- MariaDB atau MySQL yang sudah berjalan

## Instalasi

1. Clone repository dan masuk ke folder project:

   ```bash
   git clone git@github.com:Bagas34645/rotiku-backend.git
   cd rotiku-backend
   ```

2. Install dependency PHP:

   ```bash
   composer install
   ```

3. Salin file environment dan generate application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Buat database, lalu sesuaikan kredensial di `.env` (contoh untuk MariaDB
   lokal — ganti `DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD` sesuai environment
   kamu):

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=rotiku
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   ```bash
   mysql -u root -p -e "CREATE DATABASE rotiku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

5. Jalankan migration sekaligus seeder (membuat 1 admin, 10 pelanggan dummy,
   dan 15 produk roti/kue dummy):

   ```bash
   php artisan migrate:fresh --seed
   ```

6. Buat symlink storage agar foto produk bisa diakses lewat URL publik:

   ```bash
   php artisan storage:link
   ```

7. Jalankan development server:

   ```bash
   php artisan serve
   ```

   API tersedia di `http://127.0.0.1:8000/api`, dashboard admin di
   `http://127.0.0.1:8000/admin`.

## Akun Default (hasil seeder)

Semua akun hasil seeder menggunakan password **`password`**.

| Role      | Email                  | Keterangan                          |
|-----------|------------------------|--------------------------------------|
| admin     | admin@toko.com         | Login lewat `/admin`, bukan `/api/login` |
| pelanggan | budi@pelanggan.com     | Login lewat `/api/login`             |
| pelanggan | siti@pelanggan.com     | Login lewat `/api/login`             |
| pelanggan | (8 akun random lainnya, lihat `database/seeders/UserSeeder.php`) | |

## Endpoint API

Semua endpoint `/api/*` berbasis JSON. Endpoint di bawah `auth:sanctum`
membutuhkan header `Authorization: Bearer {token}` (didapat dari response
`register`/`login`).

| Method | Endpoint              | Middleware     | Keterangan                        |
|--------|------------------------|---------------|-------------------------------------|
| POST   | `/api/register`        | `throttle:5,1` | Registrasi pelanggan baru           |
| POST   | `/api/login`           | `throttle:5,1` | Login pelanggan (bukan admin)       |
| POST   | `/api/logout`          | `auth:sanctum` | Revoke token yang sedang dipakai    |
| GET    | `/api/profil`          | `auth:sanctum` | Lihat profil sendiri                |
| PUT    | `/api/profil`          | `auth:sanctum` | Update profil sendiri               |
| GET    | `/api/produk`          | publik         | Katalog produk aktif (search, pagination) — bisa diakses tanpa login (mode tamu) |
| GET    | `/api/produk/{id}`     | publik         | Detail 1 produk aktif — bisa diakses tanpa login (mode tamu) |
| POST   | `/api/pesanan`         | `auth:sanctum` | Buat pesanan baru                   |
| GET    | `/api/pesanan/riwayat` | `auth:sanctum` | Riwayat pesanan milik user sendiri  |

## Dashboard Admin

- URL: `/admin`
- Hanya user dengan `role = admin` yang bisa login dan mengakses panel
  (`User::canAccessPanel()`); pelanggan akan ditolak.
- **Produk**: CRUD lengkap, soft delete (produk yang pernah dipesan tidak bisa
  dihapus permanen), filter status aktif & stok menipis.
- **Pesanan**: read-only + aksi ubah status (transisi tervalidasi: diproses →
  dikirim/dibatalkan, dikirim → selesai/dibatalkan; tidak bisa dihapus),
  dilengkapi detail lokasi pengiriman (link Google Maps + embedded map).
- Widget ringkasan di dashboard: pesanan hari ini, pesanan perlu diproses, dan
  pendapatan bulan ini.

## Testing

```bash
php artisan test
```

Test suite (Pest/PHPUnit) mencakup Filament resource (produk & pesanan) dan
keamanan API (format error, rate limiting, IDOR, CORS, hashing).

## Struktur Dokumentasi

- `docs/Product_Requirements_Document.md` — PRD lengkap.
- `docs/Backend.md` — kumpulan prompt AI per section yang dipakai membangun
  backend ini.
- `.claude/commands/` — custom command Claude Code untuk tiap section
  (`/01-setup-migration-model` s.d. `/08-validation-security`).

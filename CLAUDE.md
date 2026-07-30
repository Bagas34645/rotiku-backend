# Rotiku — Backend (Laravel API + Filament Admin Dashboard)

Referensi sertifikasi: Tugas Praktik Demonstrasi, Skema Junior Mobile Programmer BNSP
(SKM/0317/00010/2/2019/19). Lihat `docs/Product_Requirements_Document.md` untuk requirement lengkap.

## Konteks Project

Backend untuk aplikasi penjualan roti/kue online. Backend ini punya dua sisi:
1. REST API untuk aplikasi mobile Flutter (dikonsumsi oleh pelanggan — lihat
   project `rotiku-mobile`).
2. Dashboard admin berbasis web menggunakan Laravel Filament (dipakai admin
   perusahaan untuk kelola produk dan memantau pesanan).

## Tech Stack

- Framework: Laravel (versi stable terbaru)
- Database: mariadb
- Auth API (mobile): Laravel Sanctum (token-based)
- Auth Dashboard (web): Laravel default session auth (guard terpisah dari
  Sanctum, hanya bisa diakses oleh user dengan role "admin")
- Admin panel: Laravel Filament (versi stable terbaru)
- Validasi: Form Request classes (bukan validasi inline di controller)
- Response API: API Resource (Laravel Resource classes) agar format response konsisten

## Struktur Role

- Tabel `users` punya kolom `role` dengan nilai enum: `pelanggan` atau `admin`.
- User dengan role `pelanggan` hanya bisa akses endpoint `/api/*` (via Sanctum token).
- User dengan role `admin` hanya bisa login ke dashboard Filament di `/admin`,
  TIDAK bisa login lewat endpoint `/api/login` (route API khusus pelanggan).

## Konvensi Kode

- Gunakan Eloquent relationship yang tepat, Form Request untuk validasi, API
  Resource untuk response, Policy/Gate untuk otorisasi, dan migration terpisah
  per tabel dengan foreign key yang jelas.
- Setiap generate kode, jelaskan singkat file apa saja yang dibuat/diubah dan
  di folder mana.

## Kontrak API Penting (jangan sampai mismatch dengan aplikasi Flutter)

- Body `POST /api/pesanan` menerima field persis `product_id` dan `quantity`
  (bukan `produk_id`/`qty`) — dikonsumsi oleh `rotiku-mobile` Section 4.
- Field foto produk di response API harus bernama `image_url` (full URL, hasil
  `Storage::url()`/`asset()`, bukan path relatif).
- Endpoint `GET /api/produk` dan `GET /api/produk/{id}` berada di dalam grup
  middleware `auth:sanctum` (protected, bukan publik) — konsisten dengan alur
  Flutter yang selalu mengarahkan ke login dulu sebelum katalog.

## Alur Kerja

1. Jalankan section secara berurutan lewat custom command di `.claude/commands/`
   (ketik `/` di Claude Code untuk lihat daftar command).
2. Setelah Section 1 (migration & model), jalankan `php artisan migrate:fresh --seed`.
3. Setelah tiap section API, test endpoint terkait pakai Postman/Insomnia
   sebelum lanjut ke section berikutnya.
4. Setelah Section 5-7 (Filament), akses `/admin` di browser untuk verifikasi
   dashboard admin berjalan dan hanya bisa diakses oleh user role "admin".
5. Kalau ada error hasil generate, tempel pesan error ke Claude Code dengan
   menyebutkan section yang sedang dikerjakan.
6. Pastikan nama field dan struktur response API di sini selalu konsisten
   dengan kontrak yang sudah diasumsikan di project `rotiku-mobile`.

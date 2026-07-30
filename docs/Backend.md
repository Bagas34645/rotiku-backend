# Backend.md

## Kumpulan Prompt AI untuk Vibe Coding — Backend Laravel Aplikasi Penjualan Roti & Kue

Dokumen ini berisi kumpulan prompt yang dapat digunakan langsung ke AI coding assistant (Claude Code, Cursor, dsb.) untuk membangun backend aplikasi sesuai **Product Requirements Document (PRD)**. Backend ini melayani dua sisi:

1. **REST API** — dikonsumsi oleh aplikasi mobile Flutter (lihat `Frontend.md`), khusus untuk role pelanggan.
2. **Dashboard Admin (Web)** — dibangun dengan **Laravel Filament**, digunakan admin perusahaan untuk kelola produk dan memantau pesanan beserta lokasi pengiriman pelanggan.

Setiap section adalah satu prompt independen, dikerjakan secara berurutan.

---

## Section 0 — Context Setter (Wajib Ditempel di Awal Setiap Sesi)

```
Saya sedang membangun backend untuk aplikasi penjualan roti/kue online.
Backend ini punya dua sisi:
1. REST API untuk aplikasi mobile Flutter (dikonsumsi oleh pelanggan).
2. Dashboard admin berbasis web menggunakan Laravel Filament (dipakai admin
   perusahaan untuk kelola produk dan memantau pesanan).

Tech stack:
- Framework: Laravel (versi stable terbaru)
- Database: mariadb
- Auth API (mobile): Laravel Sanctum (token-based)
- Auth Dashboard (web): Laravel default session auth (guard terpisah dari Sanctum,
  hanya bisa diakses oleh user dengan role "admin")
- Admin panel: Laravel Filament (versi stable terbaru)
- Validasi: Form Request classes (bukan validasi inline di controller)
- Response API: API Resource (Laravel Resource classes) agar format response konsisten

Struktur role:
- Tabel users punya kolom "role" dengan nilai enum: "pelanggan" atau "admin".
- User dengan role "pelanggan" hanya bisa akses endpoint /api/* (via Sanctum token).
- User dengan role "admin" hanya bisa login ke dashboard Filament di /admin,
  TIDAK bisa login lewat endpoint /api/login (route API khusus pelanggan).

Ikuti best practice Laravel: gunakan Eloquent relationship yang tepat, Form Request
untuk validasi, API Resource untuk response, Policy/Gate untuk otorisasi, dan
migration terpisah per tabel dengan foreign key yang jelas.

Setiap kali kamu generate kode, jelaskan singkat file apa saja yang dibuat/diubah
dan di folder mana.
```

---

## Section 1 — Setup Project, Migration & Model

```
Buatkan setup awal project Laravel beserta seluruh migration dan model yang
dibutuhkan untuk aplikasi ini.

Requirement:
1. Buat migration untuk tabel berikut (sesuaikan dengan konvensi Laravel,
   gunakan foreign key constraint dan index yang relevan):

   - users (tambahan dari default Laravel):
     name, email, password, phone, address, role (enum: 'pelanggan','admin',
     default 'pelanggan'), timestamps

   - products:
     id, name, description (nullable), price (decimal 10,2), stock (integer,
     default 0), image (nullable, path/url), is_active (boolean, default true),
     timestamps

   - orders:
     id, user_id (FK ke users), total_price (decimal 10,2),
     status (enum: 'diproses','dikirim','selesai','dibatalkan', default 'diproses'),
     latitude (decimal 10,7), longitude (decimal 10,7),
     delivery_address (text, nullable), timestamps

   - order_items:
     id, order_id (FK ke orders, cascade on delete), product_id (FK ke products),
     quantity (integer), price (decimal 10,2, harga produk saat transaksi —
     bukan reference ke harga produk saat ini), subtotal (decimal 10,2), timestamps

2. Buatkan model Eloquent: User, Product, Order, OrderItem dengan:
   - Relationship yang sesuai (User hasMany Order, Order belongsTo User,
     Order hasMany OrderItem, OrderItem belongsTo Product, dst).
   - $fillable/$guarded yang tepat.
   - Cast untuk kolom decimal, boolean, dan enum.
   - Accessor untuk format harga jika diperlukan.

3. Buatkan seeder untuk:
   - 1 user admin default (email: admin@toko.com, role: admin)
   - beberapa user pelanggan dummy
   - 10-15 produk roti/kue dummy dengan nama, harga, dan stok bervariasi

4. Buatkan factory untuk User, Product, dan Order agar mudah dipakai testing.

Tampilkan seluruh file migration, model, seeder, dan factory yang dibuat.
```

---

## Section 2 — API Autentikasi Pelanggan (Sanctum)

```
Buatkan API autentikasi untuk pelanggan menggunakan Laravel Sanctum.

Requirement:
1. Endpoint POST /api/register:
   - Terima: name, email, password, password_confirmation, phone (opsional)
   - Validasi via RegisterRequest (Form Request): email unique, password
     minimal 8 karakter & confirmed, name required.
   - Buat user baru dengan role = "pelanggan" secara otomatis (role admin
     TIDAK BISA dibuat lewat endpoint ini).
   - Return: token Sanctum + data user (via UserResource), status 201.

2. Endpoint POST /api/login:
   - Terima: email, password.
   - Validasi via LoginRequest.
   - PENTING: hanya user dengan role "pelanggan" yang boleh login lewat
     endpoint ini. Jika user yang mencoba login punya role "admin", tolak
     dengan pesan error yang jelas ("Silakan login melalui halaman admin").
   - Jika kredensial salah, return 401 dengan pesan error umum (jangan bocorkan
     apakah email atau password yang salah).
   - Return: token Sanctum + data user, status 200.

3. Endpoint POST /api/logout (protected, middleware auth:sanctum):
   - Revoke token yang sedang dipakai (currentAccessToken()->delete()).
   - Return 200 dengan pesan sukses.

4. Endpoint GET /api/profil dan PUT /api/profil (protected):
   - GET: return data user yang sedang login (via UserResource).
   - PUT: update name, phone, address milik user yang sedang login saja
     (validasi via UpdateProfileRequest).

5. Buatkan UserResource (API Resource) yang menampilkan field aman saja
   (jangan expose password/token di response manapun kecuali saat login/register).

6. Daftarkan semua route di routes/api.php dengan grouping middleware yang rapi
   (public routes vs protected routes dengan middleware auth:sanctum).

Tampilkan kode AuthController.php, RegisterRequest.php, LoginRequest.php,
UpdateProfileRequest.php, UserResource.php, dan potongan routes/api.php terkait.
```

---

## Section 3 — API Produk (Read-Only untuk Pelanggan)

```
Buatkan API produk untuk dikonsumsi aplikasi mobile pelanggan (read-only,
karena create/update/delete produk hanya lewat dashboard admin Filament).

Requirement:
1. Endpoint GET /api/produk:
   - Return list produk yang is_active = true saja.
   - Support query parameter opsional: ?search=nama_produk untuk filter
     berdasarkan nama (LIKE query).
   - Support pagination (misalnya 20 item per halaman) menggunakan
     Laravel pagination bawaan, response tetap konsisten format API Resource.
   - Gunakan ProductResource untuk format response (id, name, description,
     price, stock, image_url, is_available berdasarkan stock > 0).

2. Endpoint GET /api/produk/{id}:
   - Return detail 1 produk berdasarkan id.
   - Jika produk tidak ditemukan atau is_active = false, return 404 dengan
     pesan yang jelas.

3. Pastikan field "image" di response dikonversi jadi full URL (gunakan
   Storage::url() atau asset() sesuai konfigurasi filesystem, bukan path relatif saja).

4. Daftarkan endpoint ini di dalam grup middleware auth:sanctum (protected),
   BUKAN public. Ini untuk konsisten dengan alur aplikasi Flutter yang selalu
   mengarahkan user ke halaman login terlebih dahulu sebelum bisa mencapai
   halaman katalog (lihat Frontend.md Section 1 — redirect logic go_router),
   sehingga endpoint publik untuk produk sebenarnya tidak pernah diakses tanpa
   token. Menjaga endpoint ini protected juga menyederhanakan middleware
   grouping di routes/api.php (satu grup auth:sanctum untuk semua endpoint
   selain register/login).

Tampilkan kode ProductController.php (method index & show saja), ProductResource.php,
dan potongan routes/api.php terkait.
```

---

## Section 4 — API Pesanan (Create & Riwayat untuk Pelanggan)

```
Buatkan API pesanan untuk pelanggan (protected, middleware auth:sanctum).

Requirement:
1. Endpoint POST /api/pesanan:
   - Terima body: items (array of {product_id, quantity}), latitude, longitude,
     delivery_address (opsional). PENTING: nama field harus persis "product_id"
     dan "quantity" (bukan "produk_id"/"qty") agar sesuai kontrak yang dipakai
     aplikasi Flutter di Frontend.md Section 4.
   - Validasi via CreateOrderRequest: items minimal 1 item, quantity minimal 1,
     latitude & longitude wajib diisi dan dalam rentang valid (-90 to 90 untuk
     latitude, -180 to 180 untuk longitude), product_id harus ada di tabel products
     dan is_active = true.
   - Di dalam DB transaction (DB::transaction), lakukan:
     a. Cek stok masing-masing produk cukup atau tidak, jika tidak cukup
        rollback dan return error 422 dengan pesan produk mana yang stoknya kurang.
     b. Hitung subtotal per item (price saat ini x quantity) dan total_price.
     c. Buat record Order (user_id dari user yang login, status default "diproses").
     d. Buat record OrderItem untuk setiap item, simpan price saat transaksi
        (bukan reference ke price produk yang bisa berubah nanti).
     e. Kurangi stock produk sesuai quantity yang dipesan.
   - Return data pesanan lengkap (dengan items) via OrderResource, status 201.

2. Endpoint GET /api/pesanan/riwayat:
   - Return seluruh pesanan milik user yang sedang login SAJA (where user_id =
     auth()->id(), jangan sampai pelanggan bisa lihat pesanan pelanggan lain).
   - Urutkan dari terbaru (orderBy created_at desc).
   - Include relasi items beserta nama produk (eager load dengan with('items.product')
     untuk hindari N+1 query).
   - Gunakan OrderResource dengan nested OrderItemResource.

3. Buatkan OrderResource dan OrderItemResource yang menampilkan data terformat
   rapi (harga dalam format number, status dalam bentuk readable).

Tampilkan kode OrderController.php (method store & riwayat), CreateOrderRequest.php,
OrderResource.php, OrderItemResource.php, dan potongan routes/api.php terkait.
```

---

## Section 5 — Setup Filament & Autentikasi Admin

```
Install dan konfigurasikan Laravel Filament untuk dashboard admin.

Requirement:
1. Install Filament (panel default di path /admin) dan jelaskan command yang
   perlu dijalankan (composer require, php artisan filament:install --panels, dst).

2. Konfigurasikan Filament agar HANYA user dengan role = "admin" yang bisa
   login dan mengakses panel /admin:
   - Implementasikan FilamentUser contract di model User, method
     canAccessPanel() harus return true hanya jika $this->role === 'admin'.
   - User dengan role "pelanggan" yang mencoba akses /admin harus ditolak
     (403 atau redirect ke halaman login dengan pesan error).

3. Sesuaikan branding dasar panel Filament: nama panel "Admin Toko Roti",
   warna primary sesuai tema hangat (coklat/oranye), dan logo placeholder.

4. Pastikan halaman login Filament terpisah total dari flow login API mobile
   (Sanctum) — keduanya independen, tidak saling mempengaruhi.

Tampilkan kode app/Providers/Filament/AdminPanelProvider.php (atau file
konfigurasi panel yang relevan) dan perubahan pada model User.php.
```

---

## Section 6 — Filament Resource: Kelola Produk

```
Buatkan Filament Resource untuk kelola produk (CRUD lengkap dari dashboard admin).

Requirement:
1. Generate ProductResource dengan form berisi field:
   - name (TextInput, required)
   - description (Textarea, opsional)
   - price (TextInput numeric, required, prefix "Rp")
   - stock (TextInput numeric, required, minimal 0)
   - image (FileUpload, disimpan ke storage/app/public/products, dengan
     preview gambar)
   - is_active (Toggle, default true)

2. Table list produk menampilkan kolom: foto (thumbnail kecil), nama, harga
   (format Rupiah), stok (dengan badge warna merah jika stock < 5 sebagai
   peringatan stok menipis), status aktif (badge), dan tombol edit/hapus.

3. Tambahkan filter di table: filter berdasarkan status aktif/non-aktif,
   dan filter produk dengan stok menipis (< 5).

4. Tambahkan search berdasarkan nama produk (default Filament searchable).

5. Tambahkan konfirmasi sebelum hapus produk (built-in Filament delete
   confirmation), dan pastikan produk yang sudah pernah dipesan (ada di
   order_items) tidak bisa dihapus permanen — gunakan soft delete
   (tambahkan migration untuk soft delete di tabel products jika belum ada)
   agar histori pesanan lama tetap valid.

6. Urutkan default table berdasarkan created_at terbaru.

Tampilkan kode ProductResource.php lengkap (form, table, filter), beserta
migration tambahan untuk soft delete jika diperlukan.
```

---

## Section 7 — Filament Resource: Monitoring Pesanan & Lokasi Pelanggan

```
Buatkan Filament Resource untuk memantau seluruh pesanan yang masuk beserta
lokasi pengiriman pelanggan (read-heavy, admin terutama memantau & update status).

Requirement:
1. Generate OrderResource dengan table list menampilkan kolom:
   - nama pelanggan (dari relasi user)
   - ringkasan produk yang dipesan (misal "Roti Coklat x2, Donat x1" —
     gabungkan dari order_items)
   - total_price (format Rupiah)
   - status (badge warna berbeda per status: kuning=diproses, biru=dikirim,
     hijau=selesai, merah=dibatalkan)
   - tanggal pesan (created_at, format tanggal Indonesia)

2. Tambahkan filter berdasarkan status pesanan dan rentang tanggal (date range filter).

3. Tambahkan search berdasarkan nama pelanggan.

4. Buatkan halaman detail/view pesanan (Filament ViewRecord atau infolist) yang
   menampilkan:
   - Data lengkap pelanggan (nama, no. HP, email)
   - Daftar item pesanan beserta qty dan subtotal masing-masing
   - Titik koordinat pengiriman (latitude, longitude) ditampilkan sebagai teks
   - Embed link "Buka di Google Maps" yang mengarah ke
     https://www.google.com/maps?q={latitude},{longitude}
   - Jika memungkinkan, tampilkan juga embedded map sederhana (iframe Google Maps
     atau Leaflet) menggunakan custom Filament view/infolist component.

5. Tambahkan action untuk mengubah status pesanan langsung dari table row atau
   halaman detail (dropdown/select action Filament: diproses → dikirim → selesai,
   atau dibatalkan). Pastikan perubahan status tervalidasi (misalnya pesanan yang
   sudah "selesai" tidak bisa diubah lagi ke "diproses").

6. Pesanan TIDAK BISA dihapus dari dashboard (nonaktifkan action delete) untuk
   menjaga integritas data histori — admin hanya bisa mengubah status.

7. Tambahkan widget ringkasan di dashboard utama Filament: total pesanan hari ini,
   total pesanan berstatus "diproses" (perlu perhatian admin), dan total pendapatan
   bulan ini (gunakan Filament Widget StatsOverviewWidget).

Tampilkan kode OrderResource.php lengkap (table, filter, infolist/view page,
action ubah status) dan widget OrderStatsWidget.php.
```

---

## Section 8 — Validasi, Error Handling & Keamanan API

```
Perkuat validasi, error handling, dan keamanan pada seluruh REST API.

Requirement:
1. Buatkan custom exception handler (di app/Exceptions/Handler.php atau
   bootstrap/app.php sesuai versi Laravel) khusus untuk request ke /api/*:
   - ValidationException → return 422 dengan format konsisten
     { message, errors: {field: [pesan]} }
   - AuthenticationException (token invalid/expired) → return 401 dengan
     format konsisten { message: "Unauthenticated." }
   - ModelNotFoundException → return 404 dengan format konsisten
     { message: "Data tidak ditemukan." }
   - Exception umum lainnya → return 500 tanpa membocorkan stack trace ke
     client saat APP_DEBUG=false (production).

2. Pastikan seluruh Form Request menggunakan pesan error berbahasa Indonesia
   yang jelas dan actionable (custom messages() di tiap Form Request).

3. Tambahkan rate limiting pada endpoint login & register (misalnya maksimal
   5 percobaan per menit per IP) menggunakan Laravel throttle middleware,
   untuk mencegah brute force.

4. Pastikan setiap query yang melibatkan data milik user (riwayat pesanan,
   profil) selalu di-scope ke user yang sedang login — audit ulang semua
   controller di Section 2-4 untuk memastikan tidak ada IDOR (Insecure Direct
   Object Reference) vulnerability, misalnya pelanggan A tidak bisa akses
   data pesanan pelanggan B walau tahu order ID-nya.

5. Tambahkan CORS configuration (config/cors.php) yang sesuai agar aplikasi
   Flutter bisa mengakses API dari domain/origin yang diizinkan.

6. Pastikan semua password di-hash dengan bcrypt (default Laravel), dan tidak
   ada password/token yang ter-log di storage/logs/laravel.log.

Tampilkan kode Handler.php (atau bootstrap/app.php bagian exception),
contoh custom messages() di salah satu Form Request, dan konfigurasi
throttle middleware pada routes/api.php.
```

---

## Cara Pakai Dokumen Ini

1. Jalankan **Section 0** di awal sesi AI coding (sekali per sesi/project baru).
2. Jalankan Section 1 → 8 secara berurutan, satu per satu, agar AI tidak generate semua sekaligus dan hasilnya lebih terarah.
3. Setelah setiap section, jalankan `php artisan migrate:fresh --seed` (khusus setelah Section 1) dan test endpoint terkait menggunakan Postman/Insomnia sebelum lanjut ke section berikutnya.
4. Setelah Section 5-7 (Filament), akses `/admin` di browser untuk verifikasi dashboard admin berjalan dan hanya bisa diakses oleh user dengan role "admin".
5. Jika ada error dari hasil generate, tempel pesan error tersebut ke AI dengan konteks section yang sedang dikerjakan.
6. Dokumen ini melengkapi `Frontend.md` (aplikasi Flutter untuk pelanggan). Pastikan nama field dan struktur response API di sini konsisten dengan endpoint yang sudah diasumsikan di `Frontend.md`.

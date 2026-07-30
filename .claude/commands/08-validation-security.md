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

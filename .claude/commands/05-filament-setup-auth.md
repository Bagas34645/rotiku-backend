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

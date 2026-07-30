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

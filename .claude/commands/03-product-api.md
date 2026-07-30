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
   halaman katalog, sehingga endpoint publik untuk produk sebenarnya tidak
   pernah diakses tanpa token. Menjaga endpoint ini protected juga
   menyederhanakan middleware grouping di routes/api.php (satu grup
   auth:sanctum untuk semua endpoint selain register/login).

Tampilkan kode ProductController.php (method index & show saja), ProductResource.php,
dan potongan routes/api.php terkait.

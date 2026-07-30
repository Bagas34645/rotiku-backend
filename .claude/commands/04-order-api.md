Buatkan API pesanan untuk pelanggan (protected, middleware auth:sanctum).

Requirement:
1. Endpoint POST /api/pesanan:
   - Terima body: items (array of {product_id, quantity}), latitude, longitude,
     delivery_address (opsional). PENTING: nama field harus persis "product_id"
     dan "quantity" (bukan "produk_id"/"qty") agar sesuai kontrak yang dipakai
     aplikasi Flutter.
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

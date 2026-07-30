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

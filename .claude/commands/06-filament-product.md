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

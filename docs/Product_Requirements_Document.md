# Product Requirements Document (PRD)

## Aplikasi Mobile Penjualan Roti dan Kue Online

| | |
|---|---|
| **Nama Produk** | Rotiku (working title) |
| **Jenis Dokumen** | Product Requirements Document |
| **Versi** | 1.0 |
| **Tanggal** | 30 Juli 2026 |
| **Referensi** | Soal Tugas Praktik Demonstrasi (TPD) – Skema Sertifikasi Junior Mobile Programmer, BNSP, Nomor SKM/0317/00010/2/2019/19 |
| **Tech Stack** | Flutter (Frontend Mobile) + Laravel (Backend REST API) + mariadb (Database) |

---

## 1. Latar Belakang

Sebuah perusahaan roti membutuhkan aplikasi mobile untuk menjual produk roti dan kue secara online. Saat ini penjualan dilakukan secara konvensional sehingga menyulitkan perusahaan menjangkau pelanggan yang lebih luas dan memantau pesanan secara real-time. Aplikasi ini diharapkan dapat menampilkan katalog produk, memproses pemesanan, mencatat lokasi pengiriman pelanggan menggunakan GPS, serta memungkinkan admin memantau seluruh data pesanan yang masuk.

## 2. Tujuan Produk

1. Memungkinkan pelanggan melihat katalog roti dan kue beserta harga secara online.
2. Memungkinkan pelanggan melakukan pemesanan produk secara langsung melalui aplikasi mobile.
3. Menangkap lokasi rumah pelanggan menggunakan GPS smartphone sebagai titik koordinat pengiriman.
4. Menyimpan seluruh data pesanan ke server agar dapat dipantau oleh admin perusahaan.
5. Menyediakan dashboard admin untuk melihat dan mengelola data pelanggan serta pesanan.

## 3. Target Pengguna

| Peran | Deskripsi |
|---|---|
| **Pelanggan (Customer)** | Pengguna umum yang ingin melihat katalog dan memesan roti/kue secara online melalui aplikasi mobile. |
| **Admin** | Pihak perusahaan yang memantau data pelanggan, pesanan masuk, dan mengelola katalog produk. |

## 4. Lingkup (Scope)

### 4.1 Termasuk dalam Lingkup
- Aplikasi mobile Android (client) menggunakan Flutter.
- REST API backend menggunakan Laravel.
- Database mariadb untuk penyimpanan data produk, pelanggan, dan pesanan.
- Fitur pengambilan lokasi GPS pelanggan saat proses checkout.
- Panel/dashboard admin sederhana untuk memantau pesanan (berbasis web, dibangun dengan Laravel/Filament atau Blade).

### 4.2 Di Luar Lingkup (Out of Scope)
- Pembayaran online (payment gateway) — asumsi pembayaran dilakukan COD/transfer manual, kecuali disepakati lain oleh asesor/dosen pembimbing.
- Aplikasi versi iOS (fokus awal pada AVD/HP Android sesuai spesifikasi soal).
- Sistem loyalty/poin pelanggan.

## 5. Studi Kasus (Ringkasan dari Soal)

Perusahaan roti membutuhkan aplikasi yang dapat:
- Menampilkan roti dan kue yang dijual beserta informasi harga.
- Memungkinkan orang lain (pelanggan) membeli secara langsung.
- Meminta data pelanggan beserta titik koordinat rumah (memanfaatkan GPS smartphone) saat transaksi.
- Menyimpan data tersebut ke server.
- Memungkinkan admin perusahaan melihat data pelanggan yang memesan roti/kue.

## 6. Kebutuhan Fungsional (Functional Requirements)

### 6.1 Modul Pelanggan (Customer App – Flutter)

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-01 | Sistem menyediakan halaman registrasi dan login pelanggan. | High |
| FR-02 | Sistem menampilkan katalog produk roti dan kue beserta nama, foto, deskripsi, dan harga. | High |
| FR-03 | Pelanggan dapat melihat detail produk. | High |
| FR-04 | Pelanggan dapat menambahkan produk ke keranjang (cart) dengan jumlah tertentu. | High |
| FR-05 | Pelanggan dapat melakukan checkout/pemesanan langsung dari keranjang. | High |
| FR-06 | Sistem mengambil titik koordinat (latitude, longitude) rumah pelanggan menggunakan GPS smartphone saat checkout. | High |
| FR-07 | Pelanggan dapat melihat/mengoreksi titik lokasi pada peta sebelum konfirmasi pesanan. | Medium |
| FR-08 | Sistem menyimpan data pesanan (produk, jumlah, total harga, data pelanggan, koordinat lokasi) ke server melalui REST API. | High |
| FR-09 | Pelanggan dapat melihat riwayat dan status pesanan miliknya. | Medium |
| FR-10 | Pelanggan dapat melihat/mengubah profil (nama, no. HP, alamat). | Medium |

### 6.2 Modul Admin (Dashboard – Laravel)

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-11 | Admin dapat login ke dashboard admin. | High |
| FR-12 | Admin dapat mengelola data produk (tambah, ubah, hapus, atur harga & stok). | High |
| FR-13 | Admin dapat melihat seluruh data pesanan yang masuk beserta data pelanggan dan titik koordinat pengiriman. | High |
| FR-14 | Admin dapat melihat lokasi pengiriman pelanggan pada peta (embed Google Maps/OpenStreetMap berdasarkan lat/lng). | Medium |
| FR-15 | Admin dapat mengubah status pesanan (diproses, dikirim, selesai, dibatalkan). | Medium |
| FR-16 | Admin dapat melihat laporan/ringkasan penjualan sederhana. | Low |

### 6.3 Modul Backend / API (Laravel)

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-17 | Menyediakan REST API untuk autentikasi (register, login, logout) menggunakan Laravel Sanctum. | High |
| FR-18 | Menyediakan endpoint CRUD produk. | High |
| FR-19 | Menyediakan endpoint pembuatan pesanan (order) lengkap dengan data lokasi. | High |
| FR-20 | Menyediakan endpoint untuk pelanggan melihat riwayat pesanan sendiri. | Medium |
| FR-21 | Menyediakan endpoint khusus admin (role-based access) untuk melihat semua pesanan. | High |
| FR-22 | Validasi input di sisi server (harga, stok, format koordinat, dsb). | High |

## 7. Kebutuhan Non-Fungsional (Non-Functional Requirements)

| ID | Kebutuhan |
|---|---|
| NFR-01 | Aplikasi mobile dapat dijalankan pada Android Virtual Device (AVD) maupun perangkat Android fisik. |
| NFR-02 | Aplikasi dapat berjalan dengan koneksi internet minimal 10 Mbps atau 4G+. |
| NFR-03 | API merespons request dalam waktu wajar (< 2 detik untuk operasi standar pada kondisi jaringan normal). |
| NFR-04 | Data pelanggan dan pesanan disimpan aman; password di-hash (bcrypt) dan komunikasi API menggunakan token autentikasi. |
| NFR-05 | Aplikasi menggunakan HTTPS untuk komunikasi antara Flutter dan Laravel API. |
| NFR-06 | Antarmuka aplikasi mudah digunakan (user-friendly) dan responsif terhadap berbagai ukuran layar Android. |
| NFR-07 | Sistem dapat menangani penambahan jumlah produk dan pesanan tanpa perubahan arsitektur besar (skalabilitas dasar). |

## 8. Alur Pengguna Utama (User Flow)

### 8.1 Alur Pemesanan Pelanggan
1. Pelanggan membuka aplikasi dan login/registrasi.
2. Pelanggan melihat katalog roti dan kue.
3. Pelanggan memilih satu atau beberapa produk berbeda dan menambahkannya ke
   keranjang (bisa ulangi langkah ini untuk beberapa produk sekaligus sebelum checkout).
4. Pelanggan membuka halaman keranjang untuk meninjau/mengubah qty atau
   menghapus item, lalu menuju halaman checkout.
5. Aplikasi meminta izin akses lokasi (GPS) dan mengambil titik koordinat rumah pelanggan.
6. Pelanggan mengonfirmasi seluruh isi keranjang beserta lokasi pengiriman.
7. Aplikasi mengirim seluruh item pesanan (bisa lebih dari 1 produk dalam
   1 request) ke server melalui REST API (Laravel).
8. Server menyimpan data ke database mariadb dan mengembalikan konfirmasi pesanan.
9. Keranjang otomatis dikosongkan, dan pelanggan melihat status pesanan pada halaman riwayat.

### 8.2 Alur Pemantauan Admin
1. Admin login ke dashboard.
2. Admin melihat daftar pesanan masuk beserta data pelanggan dan lokasi.
3. Admin memperbarui status pesanan.
4. Admin dapat mengelola data produk (stok, harga, ketersediaan).

## 9. Desain Arsitektur Sistem

```
┌─────────────────────┐        HTTPS / REST API (JSON)        ┌──────────────────────┐
│   Flutter Mobile App │ ─────────────────────────────────────▶│   Laravel Backend     │
│  (Customer - Android)│ ◀─────────────────────────────────────│   (REST API + Auth)   │
└─────────────────────┘                                        └──────────┬───────────┘
        │                                                                 │
        │ geolocator/location plugin                                     │ Eloquent ORM
        │ (ambil GPS lat/lng)                                            ▼
        │                                                       ┌──────────────────────┐
        ▼                                                       │      mariadb Database    │
  Google Maps SDK (opsional,                                    │ (users, products,      │
  menampilkan titik lokasi)                                     │  orders, order_items)  │
                                                                 └──────────────────────┘
                                                                          ▲
                                                                          │
                                                        ┌──────────────────────────┐
                                                        │  Admin Dashboard (Web)    │
                                                        │  Laravel Blade/Filament   │
                                                        └──────────────────────────┘
```

## 10. Rancangan Struktur Data (High-Level)

| Tabel | Kolom Utama |
|---|---|
| **users** | id, name, email, phone, password, role (customer/admin), address |
| **products** | id, name, description, price, stock, image, category |
| **orders** | id, user_id, total_price, status, latitude, longitude, delivery_address, created_at |
| **order_items** | id, order_id, product_id, quantity, subtotal |

## 11. Tech Stack Detail

| Layer | Teknologi | Keterangan |
|---|---|---|
| Mobile Frontend | **Flutter (Dart)** | State management: Provider/Riverpod/Bloc; HTTP client: `dio`/`http` |
| Lokasi/GPS | **geolocator** / **location** package | Mengambil koordinat lat/lng pelanggan |
| Peta (opsional) | Google Maps Flutter Plugin | Menampilkan titik lokasi pengiriman |
| Backend API | **Laravel** | REST API, validasi, business logic |
| Autentikasi | **Laravel Sanctum** | Token-based auth untuk mobile API |
| Database | **mariadb** | Relational database untuk produk, pesanan, pengguna |
| Admin Dashboard | Laravel Blade / Filament | Panel monitoring pesanan dan pengelolaan produk |
| Hosting/Deployment | VPS/Shared hosting mendukung PHP & mariadb | Untuk keperluan demonstrasi/asesmen |

## 12. Kesesuaian dengan Unit Kompetensi (Skema BNSP Junior Mobile Programmer)

Daftar unit kompetensi berikut disalin persis dari bagian "C. Langkah Kerja"
pada *SOAL TPD JMP.pdf* (SKM/0317/00010/2/2019/19), sehingga referensinya
akurat terhadap dokumen soal, bukan asumsi.

| Unit Kompetensi | Judul Unit (Soal) | Implementasi / Bukti di Aplikasi |
|---|---|---|
| J.612000.001.01 | Menunjukkan Platform Operating System dan Bahasa Pemrograman di dalam Perangkat Lunak | Flutter (Dart) berjalan di platform Android; pemilihan Laravel (PHP) untuk backend |
| J.612000.003.01 | Merancang Database dan Data Persistence pada Mobile Data | Desain tabel mariadb (users, products, orders, order_items), Eloquent ORM di Laravel, local caching produk (sqflite/Hive) di Flutter untuk mode offline |
| J.612000.006.01 | Menjelaskan Mobile Location Based Service, GPS dan Mobile Navigation | Fitur pengambilan koordinat GPS pelanggan (package geolocator) saat checkout, preview lokasi di mini map |
| J.612000.007.01 | Merancang Mobile Interface | Desain UI katalog produk, keranjang (cart), checkout, riwayat pesanan, profil — mengikuti Material 3 theming |
| J.612000.008.01 | Menjelaskan Dasar-dasar Mobile Security | Penggunaan HTTPS, token auth (Sanctum), penyimpanan token di flutter_secure_storage, hashing password (bcrypt) |
| J.612000.022.01 | Menunjukkan Mobile Sensor dan Spesifikasi Teknis untuk Mobile Computing | Pemanfaatan sensor GPS/lokasi smartphone (via geolocator) sebagai bukti implementasi; unit ini bersifat konseptual — asesi juga perlu siap menjelaskan secara lisan ke asesor (jenis sensor mobile, desain hardware & protokol terkait) |
| J.612000.025.01 | Menentukan Mobile Cellular Network | Aplikasi bergantung pada koneksi data seluler (4G+) sesuai NFR-02; unit ini bersifat konseptual/teori — asesi perlu siap menjelaskan konsep jaringan seluler mobile secara lisan ke asesor, karena tidak semua sub-kompetensinya berupa fitur yang bisa didemonstrasikan lewat kode |

> **Catatan:** Unit J.612000.022.01 dan J.612000.025.01 lebih banyak berupa
> kompetensi "menjelaskan/menentukan" (pengetahuan konsep) dibanding
> "membangun" (implementasi kode). Untuk sesi TPD (Tugas Praktik Demonstrasi),
> siapkan juga penjelasan lisan singkat untuk kedua unit ini di samping
> demo aplikasi, karena asesor kemungkinan akan menanyakannya langsung.

## 13. Batasan (Constraints)

- Laptop pengembangan minimal Prosesor Intel i3, RAM 4GB, HDD 256GB, dengan Android Studio versi terbaru dan AVD atau HP Android untuk kompilasi.
- Koneksi internet minimal 10 Mbps atau 4G+ dengan kuota minimal 2GB.
- Waktu pengerjaan mengikuti jadwal tugas praktik/asesmen yang ditetapkan.

## 14. Kriteria Penerimaan (Acceptance Criteria)

- [ ] Pelanggan dapat melihat katalog roti/kue beserta harga.
- [ ] Pelanggan dapat melakukan pemesanan dan checkout.
- [ ] Aplikasi berhasil mengambil dan mengirim titik koordinat GPS pelanggan bersama data pesanan.
- [ ] Data pesanan tersimpan dengan benar di database mariadb melalui API Laravel.
- [ ] Admin dapat melihat seluruh data pelanggan dan pesanan yang masuk melalui dashboard.
- [ ] Aplikasi dapat dijalankan dan diuji pada AVD atau perangkat Android fisik.

## 15. Lampiran

- Referensi dokumen: *SOAL TPD JMP.pdf* – FR.IA.02 Tugas Praktik Demonstrasi, Skema Sertifikasi Junior Mobile Programmer (SKM/0317/00010/2/2019/19), Badan Nasional Sertifikasi Profesi (BNSP).

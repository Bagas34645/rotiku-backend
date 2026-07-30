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

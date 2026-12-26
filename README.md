# Sistem Informasi Pencatatan Stok Bahan Baku dan Operasional Kedai Kopi (Kedai Kopi Senja)

Aplikasi web berbasis **CodeIgniter 3.1.13**, **MySQL/MariaDB (Query Builder)**, **Role-Based Access Control (RBAC)**, dan template **Argon Dashboard (Bootstrap 5)** untuk pencatatan stok bahan baku serta operasional harian kedai kopi.

## Fitur Utama
- **Autentikasi & RBAC**: Login Bcrypt, validasi akun nonaktif (`is_active`), proteksi middleware `check_access()` (blokir HTTP 403), sidebar dinamis `get_user_menus()`, Manajemen Role + Matriks Hak Akses, Manajemen User, dan Profil Saya.
- **Dashboard Operasional**: 4 kartu statistik Argon (Total Jenis Bahan, Stok Menipis, Stok Masuk Hari Ini, Pemakaian Hari Ini) serta tabel peringatan bahan dengan `stok <= stok_minimum`.
- **Master Supplier & Bahan Baku**: CRUD berbasis Query Builder dengan badge status otomatis (`Stok Aman` hijau / `Stok Menipis` merah).
- **Transaksi Mutasi Stok**: Pencatatan transaksi `Masuk` (restok supplier, otomatis menambah stok) dan `Keluar` (pemakaian harian/rusak, validasi jumlah tidak melebihi stok tersedia lalu mengurangi stok), dengan `user_id` otomatis dari session.
- **Laporan Stok Operasional**: Filter rentang tanggal (`tanggal_awal` s.d. `tanggal_akhir`), filter jenis transaksi (`Semua` / `Masuk` / `Keluar`), dan tombol Cetak Laporan berbasis `window.print()`.

## Persyaratan Lingkungan
- XAMPP / Laragon dengan **PHP 7.4 – 8.1** (disarankan PHP 7.4)
- Apache (`mod_rewrite` aktif) & MySQL/MariaDB

## Langkah Instalasi Lokal
1. Clone atau salin folder proyek ke root web server lokal (`C:\laragon\www\final_project` atau `C:\xampp\htdocs\final_project`).
2. Pastikan Apache & MySQL aktif dan versi PHP menggunakan 7.4–8.1.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu import file `database.sql` (database `db_kedai_kopi` beserta tabel dan data awal akan dibuat otomatis).
4. Sesuaikan kredensial database pada `application/config/database.php` jika berbeda dari default (`root` tanpa password).
5. Akses aplikasi melalui browser di `http://localhost/final_project/`.

## Akun Demo Pengujian (RBAC)

| Role | Email Login | Password | Hak Akses Modul |
|---|---|---|---|
| **Administrator** | `admin@mail.com` | `admin123` | Semua 8 modul (Dashboard, Manajemen Role, Manajemen User, Data Supplier, Master Bahan Baku, Mutasi Stok, Laporan Stok, Profil Saya) |
| **Kepala Toko** | `kepala@mail.com` | `kepala123` | Dashboard, Data Supplier, Master Bahan Baku, Mutasi Stok, Laporan Stok, Profil Saya (HTTP 403 di `/roles` & `/users`) |
| **Barista** | `barista@mail.com` | `barista123` | Dashboard, Mutasi Stok, Profil Saya (HTTP 403 di `/roles`, `/users`, `/suppliers`, `/bahan`, `/laporan`) |

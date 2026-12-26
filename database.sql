-- Database: db_kedai_kopi
-- Sistem Informasi Pencatatan Stok Bahan Baku dan Operasional Kedai Kopi

CREATE DATABASE IF NOT EXISTS `db_kedai_kopi` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_kedai_kopi`;

-- --------------------------------------------------------
-- 1. Tabel RBAC: roles
-- --------------------------------------------------------
DROP TABLE IF EXISTS `mutasi_stok`;
DROP TABLE IF EXISTS `bahan_baku`;
DROP TABLE IF EXISTS `supplier`;
DROP TABLE IF EXISTS `role_access_menu`;
DROP TABLE IF EXISTS `menus`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;

CREATE TABLE `roles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `role_name` VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 2. Tabel RBAC: users
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role_id` INT NOT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 3. Tabel RBAC: menus
-- --------------------------------------------------------
CREATE TABLE `menus` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(50) NOT NULL,
  `url` VARCHAR(50) NOT NULL,
  `icon` VARCHAR(50) NOT NULL,
  `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 4. Tabel RBAC: role_access_menu
-- --------------------------------------------------------
CREATE TABLE `role_access_menu` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `role_id` INT NOT NULL,
  `menu_id` INT NOT NULL,
  CONSTRAINT `fk_ram_role` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ram_menu` FOREIGN KEY (`menu_id`) REFERENCES `menus`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 5. Tabel Operasional: supplier
-- --------------------------------------------------------
CREATE TABLE `supplier` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_supplier` VARCHAR(100) NOT NULL,
  `telepon` VARCHAR(30) DEFAULT NULL,
  `alamat` TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 6. Tabel Operasional: bahan_baku
-- --------------------------------------------------------
CREATE TABLE `bahan_baku` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_bahan` VARCHAR(30) NOT NULL,
  `nama_bahan` VARCHAR(100) NOT NULL,
  `supplier_id` INT DEFAULT NULL,
  `satuan` VARCHAR(30) NOT NULL,
  `stok` INT NOT NULL DEFAULT 0,
  `stok_minimum` INT NOT NULL DEFAULT 0,
  CONSTRAINT `fk_bahan_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `supplier`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 7. Tabel Operasional: mutasi_stok
-- --------------------------------------------------------
CREATE TABLE `mutasi_stok` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `bahan_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `jenis` ENUM('masuk', 'keluar') NOT NULL,
  `jumlah` INT NOT NULL,
  `tanggal` DATE NOT NULL,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_mutasi_bahan` FOREIGN KEY (`bahan_id`) REFERENCES `bahan_baku`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_mutasi_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================================
-- DATA AWAL (SEEDER)
-- ========================================================

-- Role (3 peran sesuai matriks UAS)
INSERT INTO `roles` (`id`, `role_name`) VALUES
(1, 'Administrator'),
(2, 'Kepala Toko'),
(3, 'Barista');

-- User Demo (Password terenkripsi Bcrypt)
-- admin@mail.com   -> admin123
-- kepala@mail.com  -> kepala123
-- barista@mail.com -> barista123
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role_id`, `is_active`) VALUES
(1, 'Administrator', 'admin@mail.com', '$2y$10$3w7tmV92mlk8UfqO9PBuTeeVOKvCNjTclpgBM7jf.mCTb8oLKdAbe', 1, 1),
(2, 'Budi Santoso', 'kepala@mail.com', '$2y$10$aUs/Viu5kuV6Wh//SOv5SeKKmmuntAY/27DcqtmtIafi9bypFXtx6', 2, 1),
(3, 'Andi Barista', 'barista@mail.com', '$2y$10$T4dxyF4LuigRSEFt2KQneurC05rrWqgALsCQ1TMc1uthZmsY15YD6', 3, 1);

-- Daftar Menu dengan Ikon Nucleo Argon
INSERT INTO `menus` (`id`, `title`, `url`, `icon`, `is_active`) VALUES
(1, 'Dashboard', 'dashboard', 'ni ni-tv-2 text-primary', 1),
(2, 'Manajemen Role', 'roles', 'ni ni-key-25 text-warning', 1),
(3, 'Manajemen User', 'users', 'ni ni-single-02 text-info', 1),
(4, 'Data Supplier', 'suppliers', 'ni ni-delivery-fast text-success', 1),
(5, 'Master Bahan Baku', 'bahan', 'ni ni-box-2 text-danger', 1),
(6, 'Mutasi Stok', 'mutasi', 'ni ni-bullet-list-67 text-dark', 1),
(7, 'Laporan Stok', 'laporan', 'ni ni-single-copy-04 text-primary', 1),
(8, 'Profil Saya', 'profile', 'ni ni-circle-08 text-secondary', 1);

-- Matriks Hak Akses Awal (RBAC)
INSERT INTO `role_access_menu` (`role_id`, `menu_id`) VALUES
-- Administrator (akses semua modul)
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5), (1, 6), (1, 7), (1, 8),
-- Kepala Toko (Dashboard, Supplier, Bahan Baku, Mutasi Stok, Laporan Stok, Profil Saya)
(2, 1), (2, 4), (2, 5), (2, 6), (2, 7), (2, 8),
-- Barista (Dashboard, Mutasi Stok, Profil Saya)
(3, 1), (3, 6), (3, 8);

-- Data Awal Supplier
INSERT INTO `supplier` (`id`, `nama_supplier`, `telepon`, `alamat`) VALUES
(1, 'PT Roastery Nusantara', '081234567890', 'Jl. Kopi Arabika No. 12, Bandung'),
(2, 'CV Susu Segar Jaya', '081298765432', 'Jl. Lembang Raya No. 45, Bandung'),
(3, 'UD Sirup & Bahan Minuman', '085611223344', 'Jl. Merdeka No. 88, Jakarta');

-- Data Awal Bahan Baku (termasuk 2 bahan dengan stok menipis untuk demo peringatan)
INSERT INTO `bahan_baku` (`id`, `kode_bahan`, `nama_bahan`, `supplier_id`, `satuan`, `stok`, `stok_minimum`) VALUES
(1, 'BHN-001', 'Biji Kopi Arabika Gayo', 1, 'gram', 3500, 1000),
(2, 'BHN-002', 'Biji Kopi Robusta Lampung', 1, 'gram', 800, 1000),
(3, 'BHN-003', 'Susu UHT Full Cream', 2, 'ml', 12000, 5000),
(4, 'BHN-004', 'Gula Aren Cair', 3, 'ml', 1500, 2000),
(5, 'BHN-005', 'Sirup Vanilla', 3, 'ml', 2500, 1000),
(6, 'BHN-006', 'Cup Plastik 16oz', 3, 'pcs', 250, 100);

-- Data Awal Mutasi Stok
INSERT INTO `mutasi_stok` (`bahan_id`, `user_id`, `jenis`, `jumlah`, `tanggal`, `keterangan`) VALUES
(1, 2, 'masuk', 2000, CURDATE(), 'Restok mingguan dari PT Roastery Nusantara'),
(3, 2, 'masuk', 6000, CURDATE(), 'Restok susu UHT pagi'),
(1, 3, 'keluar', 500, CURDATE(), 'Pemakaian harian shift pagi'),
(4, 3, 'keluar', 400, CURDATE(), 'Pemakaian harian kopi susu gula aren'),
(2, 3, 'keluar', 300, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Pemakaian shift sore');

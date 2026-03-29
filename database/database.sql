-- ============================================
-- KasKu - Aplikasi Manajemen Kas UMKM
-- Database: kasku_db
-- ============================================

CREATE DATABASE IF NOT EXISTS `kasku_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `kasku_db`;

-- ============================================
-- Tabel Users (Login & Registrasi)
-- ============================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Tabel Settings (Profil Usaha)
-- ============================================
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_usaha` VARCHAR(255) NOT NULL DEFAULT 'Toko Maju Jaya',
    `jenis_usaha` VARCHAR(255) NOT NULL DEFAULT 'Retail',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `settings` (`nama_usaha`, `jenis_usaha`) VALUES ('Toko Maju Jaya', 'Retail');

-- ============================================
-- Tabel Categories (Kategori Transaksi)
-- ============================================
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(255) NOT NULL,
    `tipe` ENUM('pemasukan', 'pengeluaran') NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Kategori Pemasukan
INSERT INTO `categories` (`nama`, `tipe`) VALUES
('Penjualan', 'pemasukan'),
('Investasi', 'pemasukan'),
('Jasa', 'pemasukan'),
('Lainnya', 'pemasukan');

-- Kategori Pengeluaran
INSERT INTO `categories` (`nama`, `tipe`) VALUES
('Bahan Baku', 'pengeluaran'),
('Gaji', 'pengeluaran'),
('Listrik', 'pengeluaran'),
('Operasional', 'pengeluaran'),
('Sewa', 'pengeluaran'),
('Lainnya', 'pengeluaran');

-- ============================================
-- Tabel Transactions (Transaksi)
-- ============================================
CREATE TABLE IF NOT EXISTS `transactions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `tipe` ENUM('pemasukan', 'pengeluaran') NOT NULL,
    `jumlah` DECIMAL(15, 2) NOT NULL,
    `kategori_id` INT NOT NULL,
    `tanggal` DATE NOT NULL,
    `keterangan` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`kategori_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Sample Data Transactions
-- ============================================
INSERT INTO `transactions` (`tipe`, `jumlah`, `kategori_id`, `tanggal`, `keterangan`) VALUES
('pemasukan', 102901290, (SELECT id FROM categories WHERE nama='Investasi' AND tipe='pemasukan' LIMIT 1), '0001-11-30', '-'),
('pemasukan', 6000000, (SELECT id FROM categories WHERE nama='Investasi' AND tipe='pemasukan' LIMIT 1), '2026-03-16', 'Return Investasi'),
('pengeluaran', 1200000, (SELECT id FROM categories WHERE nama='Sewa' AND tipe='pengeluaran' LIMIT 1), '2026-03-17', 'Sewa gudang'),
('pemasukan', 2800000, (SELECT id FROM categories WHERE nama='Penjualan' AND tipe='pemasukan' LIMIT 1), '2026-03-18', 'Penjualan offline'),
('pengeluaran', 350000, (SELECT id FROM categories WHERE nama='Operasional' AND tipe='pengeluaran' LIMIT 1), '2026-03-19', 'Biaya pengiriman'),
('pemasukan', 4500000, (SELECT id FROM categories WHERE nama='Penjualan' AND tipe='pemasukan' LIMIT 1), '2026-03-20', 'Penjualan online'),
('pengeluaran', 2500000, (SELECT id FROM categories WHERE nama='Gaji' AND tipe='pengeluaran' LIMIT 1), '2026-03-21', 'Gaji karyawan part-time'),
('pengeluaran', 800000, (SELECT id FROM categories WHERE nama='Listrik' AND tipe='pengeluaran' LIMIT 1), '2026-03-22', 'Tagihan listrik bulan Maret'),
('pemasukan', 3200000, (SELECT id FROM categories WHERE nama='Jasa' AND tipe='pemasukan' LIMIT 1), '2026-03-23', 'Pembayaran jasa konsultasi'),
('pemasukan', 5000000, (SELECT id FROM categories WHERE nama='Penjualan' AND tipe='pemasukan' LIMIT 1), '2026-03-25', 'Penjualan produk bulan Maret');

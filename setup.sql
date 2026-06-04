-- ============================================
-- Volten Mitra Web Generator - Database Setup
-- Jalankan di phpMyAdmin setelah buat database
-- ============================================

-- Tabel Mitra
CREATE TABLE IF NOT EXISTS `mitra` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `slug`          VARCHAR(100) NOT NULL UNIQUE,
    `nama`          VARCHAR(255) NOT NULL,
    `foto`          VARCHAR(255) NOT NULL,
    `whatsapp`      VARCHAR(20) NOT NULL,
    `is_active`     TINYINT(1) DEFAULT 1,
    `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_slug` (`slug`),
    INDEX `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS `admin` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `username`      VARCHAR(50) NOT NULL UNIQUE,
    `password`      VARCHAR(255) NOT NULL,
    `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert admin default (username: admin, password: volten2026)
-- GANTI PASSWORD INI SETELAH DEPLOY!
INSERT INTO `admin` (`username`, `password`) VALUES 
('admin', '$2y$10$8K1p/a0dL1LXMIgoEDFrOOemGlqJPFoX4E15.vKlKgYBC6bD4qJMy');

-- Insert mitra contoh pertama
INSERT INTO `mitra` (`slug`, `nama`, `foto`, `whatsapp`, `is_active`) VALUES 
('irfansyah', 'Irfansyah', 'irfansyah.jpg', '6281211342625', 1);

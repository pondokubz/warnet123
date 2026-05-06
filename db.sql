-- Buat database
CREATE DATABASE IF NOT EXISTS `komputer_usage`;
USE `komputer_usage`;

-- Tabel untuk user/santri
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `role` ENUM('santri', 'admin') NOT NULL DEFAULT 'santri',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel untuk admin (jika perlu username/password)
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,  -- Simpan hash password (md5/sha1 tidak disarankan, gunakan password_hash)
  `nama` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel untuk data penggunaan komputer
CREATE TABLE IF NOT EXISTS `komputer_usage` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_santri` VARCHAR(100) NOT NULL,
  `keperluan` VARCHAR(100) NOT NULL,
  `penanggung_jawab` VARCHAR(100) DEFAULT NULL,  -- Ustad/asatidz
  `waktu_masuk` DATETIME NOT NULL,
  `waktu_keluar` DATETIME DEFAULT NULL,
  `durasi` VARCHAR(50) DEFAULT NULL,
  `catatan` TEXT DEFAULT NULL,
  `status` ENUM('aktif', 'selesai') NOT NULL DEFAULT 'aktif',
  `ip_address` VARCHAR(45) DEFAULT NULL,  -- Untuk melacak komputer
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel untuk log aktivitas (untuk deteksi penutupan tab)
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `action` VARCHAR(50) NOT NULL,  -- "start", "end", "force_end"
  `waktu` DATETIME NOT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `komputer_usage_id` INT DEFAULT NULL
);

-- Insert admin default (username: admin, password: admin123)
INSERT INTO `admins` (`username`, `password`, `nama`)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Pondok');
-- Password: admin123 (di-hash dengan password_hash)
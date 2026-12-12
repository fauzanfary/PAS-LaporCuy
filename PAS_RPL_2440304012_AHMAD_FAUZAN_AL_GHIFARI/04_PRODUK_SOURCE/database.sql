CREATE DATABASE IF NOT EXISTS laporwarga_tarakan
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE laporwarga_tarakan;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin', 'petugas', 'warga') NOT NULL,
  rt_rw VARCHAR(50) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS complaints (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nomor_tiket VARCHAR(30) NOT NULL UNIQUE,
  warga_id INT UNSIGNED NOT NULL,
  petugas_id INT UNSIGNED NULL,
  category_id INT UNSIGNED NOT NULL,
  judul VARCHAR(150) NOT NULL,
  deskripsi TEXT NOT NULL,
  lokasi VARCHAR(255) NOT NULL,
  lampiran_foto VARCHAR(255) NULL,
  status ENUM('Diajukan', 'Diproses', 'Selesai', 'Ditolak') NOT NULL DEFAULT 'Diajukan',
  tanggapan_akhir TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_complaints_warga FOREIGN KEY (warga_id) REFERENCES users(id),
  CONSTRAINT fk_complaints_petugas FOREIGN KEY (petugas_id) REFERENCES users(id),
  CONSTRAINT fk_complaints_category FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS complaint_logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  complaint_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  status_baru VARCHAR(30) NOT NULL,
  catatan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_logs_complaint FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
  CONSTRAINT fk_logs_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

INSERT IGNORE INTO categories (id, nama_kategori) VALUES
  (1, 'Infrastruktur'),
  (2, 'Kebersihan'),
  (3, 'Kesehatan'),
  (4, 'Keamanan'),
  (5, 'Pelayanan Publik'),
  (6, 'Lainnya');
